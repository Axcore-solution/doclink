<?php

namespace App\Http\Controllers;

use App\Mail\NewDemoRequest;
use App\Models\DemoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class DemoRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'clinic_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $demoRequest = DemoRequest::create(['gym_name' => $data['clinic_name']] + collect($data)->except('clinic_name')->all());

        Mail::to(config('mail.demo_requests_to', 'perfect.fahad@gmail.com'))
            ->send(new NewDemoRequest($demoRequest));

        return back()->with('status', 'ok')->withFragment('demo');
    }
}
