<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use Axcore\CoreSaas\Pdf\CardBuilder;
use Axcore\CoreSaas\Support\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        return view('patients.index', [
            'patients' => self::search($q)->withCount('visits')->latest()->paginate(25)->withQueryString(),
            'q' => $q,
            'total' => Patient::count(),
        ]);
    }

    public static function search(string $q): Builder
    {
        $query = Patient::query();
        if ($q !== '') {
            $key = Patient::phoneKey($q);
            $query->where(function (Builder $w) use ($q, $key) {
                $w->where('name', 'like', '%'.$q.'%')->orWhere('email', 'like', '%'.$q.'%');
                if ($key !== '') {
                    $w->orWhere('phone_key', 'like', '%'.$key.'%');
                }
                if (preg_match('/(\d+)\s*$/', $q, $m)) {
                    $w->orWhere('patient_no', (int) $m[1]);
                }
            });
        }

        return $query;
    }

    public function show(Patient $patient, CardBuilder $cards): View
    {
        $isDoctor = auth()->user()->isDoctorOnly(); // doctor logins never see payments; visits and documents are confined to their own by the model scope
        $patient->load(['visits.doctor', 'visits.items', 'visits.documents', 'documents']);
        if (! $isDoctor) {
            $patient->load('payments.appointment');
        }

        return view('patients.show', [
            'patient' => $patient,
            'openVisit' => $patient->visits->firstWhere('status', 'open'),
            'upcoming' => $patient->appointments()->with('doctor')->whereIn('status', ['booked', 'checked_in'])->where('starts_at', '>=', now()->startOfDay())->orderBy('starts_at')->get(),
            'doctors' => Doctor::where('active', true)->orderBy('name')->get(), // a doctor login only gets their own profile here
            'cardView' => $cards->viewData($patient->organization, self::cardData($patient)),
            'totalPaid' => $isDoctor ? 0 : $patient->payments->sum(fn ($p) => $p->amount()),
            'isDoctor' => $isDoctor,
        ]);
    }

    public function edit(Patient $patient): View
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'gender' => ['nullable', 'in:female,male,other'],
            'dob' => ['nullable', 'date', 'before:tomorrow'],
            'address' => ['nullable', 'string', 'max:255'],
            'alerts' => ['nullable', 'string', 'max:1000'],
        ]);
        $patient->update($data);

        return redirect()->route('patients.show', $patient)->with('status', __('patients.flash.saved'));
    }

    public function card(Patient $patient, CardBuilder $cards): View
    {
        return view('patients.card', ['patient' => $patient] + $cards->viewData($patient->organization, self::cardData($patient)));
    }

    public function cardPdf(Request $request, Patient $patient, CardBuilder $cards): Response
    {
        return Pdf::respond($cards->build($patient->organization, self::cardData($patient)), 'patient-card-'.Str::slug($patient->code()).'.pdf', download: $request->boolean('download'), pageNumbers: false);
    }

    public static function cardData(Patient $p): array
    {
        return [
            'holder_name' => $p->name,
            'code' => $p->code(),
            'subtitle' => $p->phone,
            'card_title' => __('patients.card_data.card_title'),
            'id_label' => __('patients.card_data.id_label'),
            'holder_label' => __('patients.card_data.holder_label'),
            'since_label' => __('patients.card_data.since_label'),
            'valid_label' => __('patients.card_data.valid_label'),
            'valid_value' => \App\Support\Fmt::monthYear($p->first_visit_on ?? $p->created_at),
            'since' => \App\Support\Fmt::date($p->first_visit_on ?? $p->created_at),
            'qr_url' => route('verify', $p->card_token),
            'terms' => __('patients.card_data.terms', ['org' => $p->organization->name]),
        ];
    }
}
