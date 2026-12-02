<?php

namespace App\Http\Controllers;

use App\Mail\ClinicMail;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\Visit;
use App\Support\Fmt;
use Axcore\CoreSaas\Pdf\InvoiceBuilder;
use Axcore\CoreSaas\Support\Pdf;
use Barryvdh\DomPDF\PDF as PdfInstance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VisitController extends Controller
{
    /** Walk-in visit (no appointment). */
    public function store(Request $request, Patient $patient): RedirectResponse
    {
        $data = $request->validate(['doctor_id' => ['required', 'integer'], 'complaint' => ['nullable', 'string', 'max:255']]);
        $doctor = Doctor::where('active', true)->findOrFail($data['doctor_id']);
        $visit = Visit::create(['patient_id' => $patient->id, 'doctor_id' => $doctor->id, 'visited_on' => today(), 'complaint' => $data['complaint'] ?? null, 'status' => 'open']);

        return redirect()->route('visits.edit', $visit);
    }

    public function edit(Visit $visit): View
    {
        $visit->load(['patient.visits' => fn ($q) => $q->where('id', '!=', $visit->id)->limit(6), 'patient.visits.doctor', 'doctor', 'items', 'documents']);

        return view('visits.edit', ['visit' => $visit, 'patient' => $visit->patient, 'previous' => $visit->patient->visits->where('status', 'completed')]);
    }

    public function update(Request $request, Visit $visit): RedirectResponse
    {
        $data = $request->validate([
            'complaint' => ['nullable', 'string', 'max:2000'],
            'diagnosis' => ['nullable', 'string', 'max:4000'],
            'notes' => ['nullable', 'string', 'max:4000'],
            'advice' => ['nullable', 'string', 'max:2000'],
            'follow_up_on' => ['nullable', 'date', 'after_or_equal:today'],
            'items' => ['nullable', 'array', 'max:40'],
            'items.*.medicine' => ['nullable', 'string', 'max:160'],
            'items.*.dosage' => ['nullable', 'string', 'max:80'],
            'items.*.frequency' => ['nullable', 'string', 'max:80'],
            'items.*.duration' => ['nullable', 'string', 'max:80'],
            'items.*.instructions' => ['nullable', 'string', 'max:255'],
            'files' => ['nullable', 'array', 'max:10'],
            'files.*' => ['file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx'],
            'file_titles' => ['nullable', 'array'],
            'file_titles.*' => ['nullable', 'string', 'max:120'],
            'action' => ['nullable', 'in:save,complete'],
        ]);

        abort_if($visit->isCompleted() && ($data['action'] ?? '') === 'complete', 422);

        DB::transaction(function () use ($visit, $data, $request) {
            $visit->update(collect($data)->only(['complaint', 'diagnosis', 'notes', 'advice', 'follow_up_on'])->all());
            $visit->items()->delete();
            foreach (array_values(array_filter($data['items'] ?? [], fn ($i) => trim((string) ($i['medicine'] ?? '')) !== '')) as $n => $item) {
                $visit->items()->create(['medicine' => $item['medicine'], 'dosage' => $item['dosage'] ?? null, 'frequency' => $item['frequency'] ?? null, 'duration' => $item['duration'] ?? null, 'instructions' => $item['instructions'] ?? null, 'sort' => $n]);
            }
            foreach ($request->file('files', []) as $i => $file) {
                $path = 'documents/'.$visit->organization_id.'/'.$visit->patient_id.'/'.Str::lower(Str::random(20)).'.'.$file->getClientOriginalExtension();
                Storage::disk('local')->put($path, file_get_contents($file->getRealPath()));
                PatientDocument::create([
                    'patient_id' => $visit->patient_id, 'visit_id' => $visit->id, 'path' => $path, 'mime' => $file->getMimeType(), 'size' => $file->getSize(),
                    'title' => trim($data['file_titles'][$i] ?? '') ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), 'uploaded_by' => auth()->id(),
                ]);
            }
        });

        if (($data['action'] ?? 'save') !== 'complete') {
            return redirect()->route('visits.edit', $visit)->with('status', __('visits.flash.saved'));
        }

        $visit->update(['status' => 'completed', 'completed_at' => now()]);
        $visit->appointment?->update(['status' => 'completed']);
        $sent = $this->email($visit->fresh(['patient', 'doctor.organization', 'items', 'documents']));

        return redirect()->route('patients.show', $visit->patient_id)->with('status', __('visits.flash.completed'))
            ->with('status_detail', $sent ? __('visits.flash.emailed_detail') : __('visits.flash.saved_detail'));
    }

    public function prescription(Request $request, Visit $visit): Response
    {
        return Pdf::respond(self::buildPrescription($visit), 'prescription-'.$visit->patient->code().'-'.$visit->visited_on->format('Ymd').'.pdf', download: $request->boolean('download'), pageNumbers: false);
    }

    public function resend(Visit $visit): RedirectResponse
    {
        $sent = $this->email($visit->load(['patient', 'doctor.organization', 'items']));

        return back()->with($sent ? 'status' : 'error', $sent ? __('visits.flash.emailed', ['email' => $visit->patient->email]) : __('visits.flash.no_email'));
    }

    public static function buildPrescription(Visit $visit): PdfInstance
    {
        $visit->loadMissing(['patient', 'doctor.organization', 'items']);

        return Pdf::make('pdf.prescription', Pdf::brandData($visit->doctor->organization, 52, 18) + [
            'visit' => $visit, 'patient' => $visit->patient, 'doctor' => $visit->doctor,
            'doctorPhoto' => Pdf::dataUri($visit->doctor->photoFile()),
        ]);
    }

    /** Emails the prescription in the patient's own language (the language they booked in, else the clinic's). */
    private function email(Visit $visit): bool
    {
        if (! $visit->patient->email) {
            return false;
        }
        $org = $visit->doctor->organization;
        $visit->loadMissing('appointment');
        $locale = Fmt::loc($visit->appointment?->locale ?: $org->locale);

        $mail = Fmt::in($locale, function () use ($visit, $org, $locale) {
            $mail = ClinicMail::make($org, __('visits.email.subject', ['org' => $org->name, 'date' => Fmt::date($visit->visited_on, $locale)]),
                '<p>'.e(__('visits.email.hi', ['name' => $visit->patient->name])).'</p><p>'.__('visits.email.body', ['doctor' => '<b>'.e($visit->doctor->name).'</b>', 'org' => e($org->name)]).'</p>'
                .($visit->follow_up_on ? '<p><b>'.e(__('visits.email.follow_up')).'</b> '.e(Fmt::longDate($visit->follow_up_on, $locale)).'</p>' : '')
                .'<p style="font-size:13px;color:#646a85">'.e(__('visits.email.footer')).'</p>');
            $mail->pdf = self::buildPrescription($visit)->output();
            $mail->pdfName = 'prescription-'.$visit->visited_on->format('Ymd').'.pdf';
            $mail->locale($locale);

            return $mail;
        });
        try {
            Mail::to($visit->patient->email)->sendNow($mail);

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
