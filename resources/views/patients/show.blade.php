@extends('layouts.app')
@section('title', $patient->name)
@push('head')<style>@include('core-saas::cards.styles')
.tl{position:relative;padding-left:26px}.tl:before{content:"";position:absolute;left:8px;top:6px;bottom:0;width:2px;background:var(--ink-100)}
.tl-item{position:relative;padding:0 0 22px}.tl-item:before{content:"";position:absolute;left:-23px;top:5px;width:12px;height:12px;border-radius:50%;background:#fff;border:3px solid var(--indigo-500)}
.tl-item.open:before{border-color:var(--amber-500)}
.rx{width:100%;border-collapse:collapse;font-size:13.5px;margin-top:8px}.rx th{font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-400);text-align:left;padding:6px 8px;background:var(--ink-50)}.rx td{padding:7px 8px;border-bottom:1px solid var(--ink-100)}
.lbl2{font-size:11px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--ink-400);margin-top:12px}</style>@endpush
@section('content')
@php $money = fn ($v) => \App\Support\Money::format($v); @endphp
<a href="{{ route('patients.index') }}" class="back-link"><x-icon name="arrow-left" :size="15" /> Patients</a>
<div class="page-head" data-animate>
  <div style="display:flex;align-items:center;gap:16px"><x-avatar :name="$patient->name" size="lg" />
    <div><h1>{{ $patient->name }}</h1><p style="display:flex;gap:10px;align-items:center;flex-wrap:wrap"><span class="code">{{ $patient->code() }}</span><span>{{ $patient->phone }}</span>@if ($patient->dob)<span>· {{ $patient->dob->age }} yrs</span>@endif @if ($patient->gender)<span>· {{ ucfirst($patient->gender) }}</span>@endif</p></div></div>
  <div class="page-actions">
    @if ($openVisit)<a class="btn btn-primary" href="{{ route('visits.edit', $openVisit) }}"><x-icon name="pen" :size="17" /> Open consultation</a>@endif
    <a href="{{ route('patients.card', $patient) }}" class="btn btn-secondary"><x-icon name="id-card" :size="17" /> Patient card</a>
    <div class="dropdown"><button type="button" class="btn btn-secondary btn-icon" data-dropdown-toggle aria-label="More"><x-icon name="more" :size="18" /></button>
      <div class="menu"><a href="{{ route('patients.edit', $patient) }}"><x-icon name="edit" :size="16" /> Edit details</a>
        <a href="{{ route('appointments.create', ['name' => $patient->name, 'phone' => $patient->phone, 'email' => $patient->email]) }}"><x-icon name="calendar" :size="16" /> Book appointment</a>
        <a href="{{ route('export', ['dataset' => 'statement', 'patient' => $patient->id, 'format' => 'pdf']) }}"><x-icon name="file-text" :size="16" /> Payment statement</a></div></div>
  </div>
</div>

@if ($patient->alerts)<div class="callout warn" data-animate style="margin-bottom:18px"><x-icon name="alert" :size="20" /><div><b>Medical alerts:</b> {{ $patient->alerts }}</div></div>@endif

<div class="grid grid-main">
  <div class="stack">
    @if (! $openVisit)
      <section class="card card-pad" data-animate style="--i:1">
        <h3>Start a visit</h3><p class="muted mt-1">Walk-in or follow-up without a booking.</p>
        <form method="POST" action="{{ route('visits.store', $patient) }}" class="fields mt-4" style="grid-template-columns:1fr 1fr auto;align-items:end">@csrf
          <div class="field"><label class="label" for="doctor_id">Doctor</label><select class="select" id="doctor_id" name="doctor_id" required>@foreach ($doctors as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div>
          <div class="field"><label class="label" for="complaint">Reason</label><input class="input" id="complaint" name="complaint" placeholder="Optional"></div>
          <button class="btn btn-primary" type="submit">Start</button>
        </form>
      </section>
    @endif

    <section class="card" data-animate style="--i:2">
      <div class="card-head"><div><h3>Visit history</h3><p>First visit {{ $patient->first_visit_on?->format('M j, Y') ?? '-' }}{{ $patient->first_visit_reason ? ': '.$patient->first_visit_reason : '' }}</p></div></div>
      <div class="card-body">
        @forelse ($patient->visits as $v)
          <div class="tl"><div class="tl-item {{ $v->isCompleted() ? '' : 'open' }}">
            <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap"><div><b>{{ $v->visited_on->format('l, M j, Y') }}</b> <span class="muted">· {{ $v->doctor->name }}</span></div>
              <div class="row-actions">
                <span class="badge {{ $v->isCompleted() ? 'badge-success' : 'badge-warning' }}">{{ $v->isCompleted() ? 'Completed' : 'In progress' }}</span>
                <a class="btn btn-secondary btn-sm" href="{{ route('visits.edit', $v) }}">{{ $v->isCompleted() ? 'View' : 'Continue' }}</a>
                @if ($v->items->count() || $v->diagnosis)<a class="btn btn-ghost btn-sm" href="{{ route('visits.prescription', $v) }}" target="_blank" rel="noopener"><x-icon name="file-text" :size="15" /> Rx</a>@endif
              </div></div>
            @if ($v->complaint)<div class="lbl2">Reason / complaint</div><p>{{ $v->complaint }}</p>@endif
            @if ($v->diagnosis)<div class="lbl2">Diagnosis</div><p style="white-space:pre-line">{{ $v->diagnosis }}</p>@endif
            @if ($v->items->count())<div class="lbl2">Prescription</div>
              <table class="rx"><thead><tr><th>Medicine</th><th>Dose</th><th>Frequency</th><th>Duration</th></tr></thead><tbody>@foreach ($v->items as $i)<tr><td><b>{{ $i->medicine }}</b>@if ($i->instructions)<div class="muted" style="font-size:12px">{{ $i->instructions }}</div>@endif</td><td>{{ $i->dosage }}</td><td>{{ $i->frequency }}</td><td>{{ $i->duration }}</td></tr>@endforeach</tbody></table>@endif
            @if ($v->documents->count())<div class="lbl2">Documents</div><div class="chips" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:6px">@foreach ($v->documents as $doc)<a class="btn btn-secondary btn-sm" href="{{ route('documents.show', $doc) }}" target="_blank" rel="noopener"><x-icon name="file-text" :size="15" /> {{ $doc->title }}</a>@endforeach</div>@endif
            @if ($v->follow_up_on)<p class="muted mt-2" style="font-size:13px"><x-icon name="calendar" :size="14" /> Follow-up {{ $v->follow_up_on->format('M j, Y') }}</p>@endif
          </div></div>
        @empty
          <x-empty-state icon="file-text" title="No visits yet" />
        @endforelse
      </div>
    </section>
  </div>

  <aside class="stack">
    <section class="card" data-animate style="--i:3">
      <div class="card-head"><div><h3>Patient card</h3></div></div>
      <a href="{{ route('patients.card', $patient) }}" style="display:block;padding:16px 20px 4px">@include('patients.partials.card-thumb')</a>
      <div class="quick-actions"><a class="qa" href="{{ route('patients.card', $patient) }}"><span class="icon-chip"><x-icon name="printer" :size="17" /></span>Print</a><a class="qa" href="{{ route('patients.card.pdf', ['patient' => $patient, 'download' => 1]) }}"><span class="icon-chip teal"><x-icon name="download" :size="17" /></span>PDF</a></div>
    </section>
    @if ($upcoming->count())
      <section class="card" data-animate style="--i:4"><div class="card-head"><div><h3>Upcoming</h3></div></div><div class="list">@foreach ($upcoming as $a)<div class="list-item"><span class="icon-chip"><x-icon name="calendar" :size="17" /></span><div class="grow"><b>{{ $a->starts_at->format('D, M j · g:i A') }}</b><small>{{ $a->doctor->name }}</small></div><x-appt-status :a="$a" /></div>@endforeach</div></section>
    @endif
    <section class="card" data-animate style="--i:5">
      <div class="card-head"><div><h3>Details</h3></div></div>
      <div class="card-body"><dl class="dl"><dt>Phone</dt><dd>{{ $patient->phone }}</dd><dt>Email</dt><dd>{{ $patient->email ?: 'Not added' }}</dd><dt>Date of birth</dt><dd>{{ $patient->dob?->format('M j, Y') ?? 'Not added' }}</dd><dt>Address</dt><dd>{{ $patient->address ?: 'Not added' }}</dd><dt>Total paid</dt><dd>{{ $money($totalPaid) }}</dd></dl></div>
    </section>
    <section class="card" data-animate style="--i:6">
      <div class="card-head"><div><h3>Payments</h3></div></div>
      <div class="list">@forelse ($patient->payments as $p)<div class="list-item"><span class="icon-chip {{ $p->isWaived() ? 'amber' : 'green' }}"><x-icon name="{{ $p->isWaived() ? 'info' : 'banknote' }}" :size="17" /></span><div class="grow"><b>{{ $p->isWaived() ? 'No fee' : $money($p->amount()) }}</b><small>{{ $p->created_at->format('M j, Y') }} · {{ $p->isWaived() ? (\App\Models\Payment::WAIVE_REASONS[$p->waived_reason] ?? '') : (\App\Models\Payment::METHODS[$p->method] ?? '') }}{{ $p->transaction_ref ? ' · '.$p->transaction_ref : '' }}</small></div>@if ($p->transaction_id)<a class="btn btn-ghost btn-sm" href="{{ route('invoices.show', $p->transaction_id) }}" target="_blank" rel="noopener" title="Receipt"><x-icon name="receipt" :size="15" /></a>@endif</div>@empty<x-empty-state icon="banknote" title="No payments yet" />@endforelse</div>
    </section>
    @if ($patient->documents->count())
      <section class="card" data-animate style="--i:7"><div class="card-head"><div><h3>All documents</h3></div></div><div class="list">@foreach ($patient->documents as $doc)<a class="list-item" href="{{ route('documents.show', $doc) }}" target="_blank" rel="noopener"><span class="icon-chip"><x-icon name="file-text" :size="17" /></span><div class="grow"><b>{{ $doc->title }}</b><small>{{ $doc->created_at->format('M j, Y') }} · {{ $doc->sizeLabel() }}</small></div></a>@endforeach</div></section>
    @endif
  </aside>
</div>
@endsection
