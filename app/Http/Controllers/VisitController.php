<?php

namespace App\Http\Controllers;

use App\Mail\ClinicMail;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\Visit;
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
            return redirect()->route('visits.edit', $visit)->with('status', 'Saved');
        }

        $visit->update(['status' => 'completed', 'completed_at' => now()]);
        $visit->appointment?->update(['status' => 'completed']);
        $sent = $this->email($visit->fresh(['patient', 'doctor.organization', 'items', 'documents']));

        return redirect()->route('patients.show', $visit->patient_id)->with('status', 'Visit completed')
            ->with('status_detail', $sent ? 'The prescription was emailed to the patient.' : 'Prescription saved. Add the patient\'s email to send it.');
    }

    public function prescription(Request $request, Visit $visit): Response
    {
        return Pdf::respond(self::buildPrescription($visit), 'prescription-'.$visit->patient->code().'-'.$visit->visited_on->format('Ymd').'.pdf', download: $request->boolean('download'), pageNumbers: false);
    }

    public function resend(Visit $visit): RedirectResponse
    {
        $sent = $this->email($visit->load(['patient', 'doctor.organization', 'items']));

        return back()->with($sent ? 'status' : 'error', $sent ? 'Prescription emailed to '.$visit->patient->email : 'This patient has no email address on file.');
    }

    public static function buildPrescription(Visit $visit): PdfInstance
    {
        $visit->loadMissing(['patient', 'doctor.organization', 'items']);

        return Pdf::make('pdf.prescription', Pdf::brandData($visit->doctor->organization, 52, 18) + [
            'visit' => $visit, 'patient' => $visit->patient, 'doctor' => $visit->doctor,
            'doctorPhoto' => Pdf::dataUri($visit->doctor->photoFile()),
        ]);
    }

    private function email(Visit $visit): bool
    {
        if (! $visit->patient->email) {
            return false;
        }
        $org = $visit->doctor->organization;
        $mail = ClinicMail::make($org, 'Your prescription from '.$org->name.' ('.$visit->visited_on->format('M j, Y').')',
            '<p>Hi '.e($visit->patient->name).',</p><p>Thank you for visiting <b>'.e($visit->doctor->name).'</b> at '.e($org->name).'. Your prescription is attached as a PDF.</p>'
            .($visit->follow_up_on ? '<p><b>Follow-up:</b> '.e($visit->follow_up_on->format('l, M j, Y')).'</p>' : '')
            .'<p style="font-size:13px;color:#646a85">Please keep this for your records. If you feel worse or have questions, contact the clinic.</p>');
        $mail->pdf = self::buildPrescription($visit)->output();
        $mail->pdfName = 'prescription-'.$visit->visited_on->format('Ymd').'.pdf';

        try {
            Mail::to($visit->patient->email)->sendNow($mail);

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
