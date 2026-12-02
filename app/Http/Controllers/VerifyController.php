<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

/**
 * Target of the QR code on patient cards. Signed-in staff of the same clinic jump to the patient file;
 * anyone else only learns that the card belongs to the clinic (no medical or contact details).
 */
class VerifyController extends Controller
{
    public function show(string $token): Response|RedirectResponse
    {
        abort_unless(preg_match('/^[A-Za-z0-9]{16,40}$/', $token) === 1, 404);
        $patient = Patient::withoutGlobalScopes()->with('organization')->where('card_token', $token)->firstOrFail();

        if (auth()->check() && auth()->user()->organization_id === $patient->organization_id) {
            return redirect()->route('patients.show', $patient);
        }

        $parts = preg_split('/\s+/u', trim($patient->name), -1, PREG_SPLIT_NO_EMPTY);

        return response()->view('verify', ['patient' => $patient, 'org' => $patient->organization, 'displayName' => $parts[0].(count($parts) > 1 ? ' '.mb_substr(end($parts), 0, 1).'.' : '')])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
