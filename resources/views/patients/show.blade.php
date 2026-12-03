@extends('layouts.app')
@section('title', $patient->name)
@push('head')<style>@include('core-saas::cards.styles')
.tl{position:relative;padding-left:26px}.tl:before{content:"";position:absolute;left:8px;top:6px;bottom:0;width:2px;background:var(--ink-100)}
.tl-item{position:relative;padding:0 0 22px}.tl-item:before{content:"";position:absolute;left:-23px;top:5px;width:12px;height:12px;border-radius:50%;background:var(--surface);border:3px solid var(--indigo-500)}
.tl-item.open:before{border-color:var(--amber-500)}
.rx{width:100%;border-collapse:collapse;font-size:13.5px;margin-top:8px}.rx th{font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-400);text-align:left;padding:6px 8px;background:var(--ink-50)}.rx td{padding:7px 8px;border-bottom:1px solid var(--ink-100)}
.lbl2{font-size:11px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--ink-400);margin-top:12px}</style>@endpush
@section('content')
@php $money = fn ($v) => \App\Support\Money::format($v); @endphp
<a href="{{ route('patients.index') }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ __('patients.show.back') }}</a>
<div class="page-head person-head" data-animate>
  <div class="person"><x-avatar :name="$patient->name" size="lg" />
    <div class="person-text"><h1>{{ $patient->name }}</h1><p class="person-meta"><span class="code">{{ $patient->code() }}</span><span class="tabular">{{ $patient->phone }}</span>@if ($patient->dob)<span>{{ trans_choice('patients.show.years', $patient->dob->age, ['count' => $patient->dob->age]) }}</span>@endif @if ($patient->gender)<span>{{ \Illuminate\Support\Facades\Lang::has('common.gender.'.$patient->gender) ? __('common.gender.'.$patient->gender) : ucfirst($patient->gender) }}</span>@endif</p></div></div>
  <div class="page-actions">
    @if ($openVisit)<a class="btn btn-primary grow-phone" href="{{ route('visits.edit', $openVisit) }}"><x-icon name="pen" :size="17" /> {{ __('patients.show.open_consult') }}</a>@endif
    <a href="{{ route('patients.card', $patient) }}" class="btn btn-secondary icon-phone" title="{{ __('patients.show.card') }}"><x-icon name="id-card" :size="17" /> <span class="btn-label">{{ __('patients.show.card') }}</span></a>
    <div class="dropdown" data-sheet-title="{{ $patient->name }}"><button type="button" class="btn btn-secondary btn-icon" data-dropdown-toggle aria-label="{{ __('patients.show.more') }}" title="{{ __('patients.show.more') }}"><x-icon name="more" :size="18" /></button>
      <div class="menu"><a href="{{ route('patients.edit', $patient) }}"><x-icon name="edit" :size="16" /> {{ __('patients.show.edit') }}</a>
        <a href="{{ route('appointments.create', ['name' => $patient->name, 'phone' => $patient->phone, 'email' => $patient->email]) }}"><x-icon name="calendar" :size="16" /> {{ __('patients.show.book') }}</a>
        @unless ($isDoctor)<a href="{{ route('export', ['dataset' => 'statement', 'patient' => $patient->id, 'format' => 'pdf']) }}"><x-icon name="file-text" :size="16" /> {{ __('patients.show.statement') }}</a>@endunless</div></div>
  </div>
</div>

@if ($patient->alerts)<div class="callout warn" data-animate style="margin-bottom:18px"><x-icon name="alert" :size="20" /><div><b>{{ __('patients.show.alerts') }}</b> {{ $patient->alerts }}</div></div>@endif

<div class="grid grid-main patient-grid">
  <div class="stack">
    @if (! $openVisit)
      <section class="card card-pad" data-animate style="--i:1">
        <h3>{{ __('patients.show.start_visit') }}</h3><p class="muted mt-1">{{ __('patients.show.start_visit_text') }}</p>
        <form method="POST" action="{{ route('visits.store', $patient) }}" class="fields start-visit mt-4">@csrf
          <div class="field"><label class="label" for="doctor_id">{{ __('patients.show.doctor') }}</label><select class="select" id="doctor_id" name="doctor_id" required>@foreach ($doctors as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div>
          <div class="field"><label class="label" for="complaint">{{ __('patients.show.reason') }}</label><input class="input" id="complaint" name="complaint" placeholder="{{ __('patients.show.optional') }}"></div>
          <button class="btn btn-primary" type="submit">{{ __('patients.show.start') }}</button>
        </form>
      </section>
    @endif

    <section class="card" data-animate style="--i:2">
      <div class="card-head"><div><h3>{{ __('patients.show.history') }}</h3><p>{{ __('patients.show.first_visit', ['date' => $patient->first_visit_on ? \App\Support\Fmt::date($patient->first_visit_on) : '-']) }}{{ $patient->first_visit_reason ? ': '.$patient->first_visit_reason : '' }}</p></div></div>
      <div class="card-body">
        @forelse ($patient->visits as $v)
          <div class="tl"><div class="tl-item {{ $v->isCompleted() ? '' : 'open' }}">
            <div class="tl-top"><div class="tl-when"><b>{{ \App\Support\Fmt::shortLongDate($v->visited_on) }}</b> <span class="muted">· {{ $v->doctor->name }}</span></div>
              <div class="row-actions">
                <span class="badge {{ $v->isCompleted() ? 'badge-success' : 'badge-warning' }}">{{ $v->isCompleted() ? __('patients.show.completed') : __('patients.show.in_progress') }}</span>
                <a class="btn btn-secondary btn-sm" href="{{ route('visits.edit', $v) }}">{{ $v->isCompleted() ? __('patients.show.view') : __('patients.show.continue') }}</a>
                @if ($v->items->count() || $v->diagnosis)<a class="btn btn-ghost btn-sm" href="{{ route('visits.prescription', $v) }}" target="_blank" rel="noopener"><x-icon name="file-text" :size="15" /> {{ __('patients.show.rx') }}</a>@endif
              </div></div>
            @if ($v->complaint)<div class="lbl2">{{ __('patients.show.complaint') }}</div><p>{{ $v->complaint }}</p>@endif
            @if ($v->diagnosis)<div class="lbl2">{{ __('patients.show.diagnosis') }}</div><p style="white-space:pre-line">{{ $v->diagnosis }}</p>@endif
            @if ($v->items->count())<div class="lbl2">{{ __('patients.show.prescription') }}</div>
              <table class="rx"><thead><tr><th>{{ __('patients.show.th_medicine') }}</th><th>{{ __('patients.show.th_dose') }}</th><th>{{ __('patients.show.th_frequency') }}</th><th>{{ __('patients.show.th_duration') }}</th></tr></thead><tbody>@foreach ($v->items as $i)<tr><td><b>{{ $i->medicine }}</b>@if ($i->instructions)<div class="muted" style="font-size:12px">{{ $i->instructions }}</div>@endif</td><td>{{ $i->dosage }}</td><td>{{ $i->frequency }}</td><td>{{ $i->duration }}</td></tr>@endforeach</tbody></table>@endif
            @if ($v->documents->count())<div class="lbl2">{{ __('patients.show.documents') }}</div><div class="chips" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:6px">@foreach ($v->documents as $doc)<a class="btn btn-secondary btn-sm" href="{{ route('documents.show', $doc) }}" target="_blank" rel="noopener"><x-icon name="file-text" :size="15" /> {{ $doc->title }}</a>@endforeach</div>@endif
            @if ($v->follow_up_on)<p class="muted mt-2" style="font-size:13px"><x-icon name="calendar" :size="14" /> {{ __('patients.show.follow_up', ['date' => \App\Support\Fmt::date($v->follow_up_on)]) }}</p>@endif
          </div></div>
        @empty
          <x-empty-state icon="file-text" :title="__('patients.show.no_visits')" />
        @endforelse
      </div>
    </section>
  </div>

  <aside class="stack">
    <section class="card" data-animate style="--i:3">
      <div class="card-head"><div><h3>{{ __('patients.show.card_title') }}</h3></div></div>
      <a href="{{ route('patients.card', $patient) }}" style="display:block;padding:16px 20px 4px">@include('patients.partials.card-thumb')</a>
      <div class="quick-actions"><a class="qa" href="{{ route('patients.card', $patient) }}"><span class="icon-chip"><x-icon name="printer" :size="17" /></span>{{ __('patients.show.print') }}</a><a class="qa" href="{{ route('patients.card.pdf', ['patient' => $patient, 'download' => 1]) }}"><span class="icon-chip teal"><x-icon name="download" :size="17" /></span>{{ __('patients.show.pdf') }}</a></div>
    </section>
    @if ($upcoming->count())
      <section class="card" data-animate style="--i:4"><div class="card-head"><div><h3>{{ __('patients.show.upcoming') }}</h3></div></div><div class="list">@foreach ($upcoming as $a)<div class="list-item"><span class="icon-chip"><x-icon name="calendar" :size="17" /></span><div class="grow"><b>{{ \App\Support\Fmt::weekday($a->starts_at) }}, {{ \App\Support\Fmt::dayMonth($a->starts_at) }} · {{ \App\Support\Fmt::time($a->starts_at) }}</b><small>{{ $a->doctor->name }}</small></div><x-appt-status :a="$a" /></div>@endforeach</div></section>
    @endif
    <section class="card" data-animate style="--i:5">
      <div class="card-head"><div><h3>{{ __('patients.show.details') }}</h3></div></div>
      <div class="card-body"><dl class="dl"><dt>{{ __('patients.show.phone') }}</dt><dd>{{ $patient->phone }}</dd><dt>{{ __('patients.show.email') }}</dt><dd>{{ $patient->email ?: __('patients.show.not_added') }}</dd><dt>{{ __('patients.show.dob') }}</dt><dd>{{ $patient->dob ? \App\Support\Fmt::date($patient->dob) : __('patients.show.not_added') }}</dd><dt>{{ __('patients.show.address') }}</dt><dd>{{ $patient->address ?: __('patients.show.not_added') }}</dd>@unless ($isDoctor)<dt>{{ __('patients.show.total_paid') }}</dt><dd>{{ $money($totalPaid) }}</dd>@endunless</dl></div>
    </section>
    @unless ($isDoctor)
    <section class="card" data-animate style="--i:6">
      <div class="card-head"><div><h3>{{ __('patients.show.payments') }}</h3></div></div>
      <div class="list">@forelse ($patient->payments as $p)<div class="list-item"><span class="icon-chip {{ $p->isWaived() ? 'amber' : 'green' }}"><x-icon name="{{ $p->isWaived() ? 'info' : 'banknote' }}" :size="17" /></span><div class="grow"><b>{{ $p->isWaived() ? __('patients.show.no_fee') : $money($p->amount()) }}</b><small>{{ \App\Support\Fmt::date($p->created_at) }} · {{ $p->isWaived() ? \App\Models\Payment::waiveLabel($p->waived_reason) : \App\Models\Payment::methodLabel($p->method) }}{{ $p->transaction_ref ? ' · '.$p->transaction_ref : '' }}</small></div>@if ($p->transaction_id)<a class="btn btn-ghost btn-sm" href="{{ route('invoices.show', $p->transaction_id) }}" target="_blank" rel="noopener" title="{{ __('patients.show.receipt') }}"><x-icon name="receipt" :size="15" /></a>@endif</div>@empty<x-empty-state icon="banknote" :title="__('patients.show.no_payments')" />@endforelse</div>
    </section>
    @endunless
    @if ($patient->documents->count())
      <section class="card" data-animate style="--i:7"><div class="card-head"><div><h3>{{ __('patients.show.all_documents') }}</h3></div></div><div class="list">@foreach ($patient->documents as $doc)<a class="list-item" href="{{ route('documents.show', $doc) }}" target="_blank" rel="noopener"><span class="icon-chip"><x-icon name="file-text" :size="17" /></span><div class="grow"><b>{{ $doc->title }}</b><small>{{ \App\Support\Fmt::date($doc->created_at) }} · {{ $doc->sizeLabel() }}</small></div></a>@endforeach</div></section>
    @endif
  </aside>
</div>
@endsection
