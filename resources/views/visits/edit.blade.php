@extends('layouts.app')
@section('title', __('visits.edit.title'))
@push('head')<style>
.med-row{display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;gap:8px;align-items:start;margin-bottom:10px}
.med-row .input{height:44px}
.med-ins{grid-column:1 / -2}
.file-row{display:grid;grid-template-columns:1fr 1.4fr auto;gap:8px;align-items:center;margin-bottom:8px}
@media (max-width:899px){.med-row{grid-template-columns:1fr 1fr 44px}.med-row .med-name{grid-column:1/-2}.med-row [data-remove]{grid-column:3;grid-row:1}.med-ins{grid-column:1/-1}.file-row{grid-template-columns:1fr}}
@media (max-width:520px){.med-row{grid-template-columns:1fr 1fr}.med-row .med-name{grid-column:1/2}.med-row [data-remove]{grid-column:2;grid-row:1;justify-self:end}}
</style>@endpush
@section('content')
@php $done = $visit->isCompleted(); @endphp
<a href="{{ route('patients.show', $patient) }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ $patient->name }}</a>
<div class="page-head person-head" data-animate>
  <div class="person"><x-avatar :name="$patient->name" size="lg" />
    <div class="person-text"><h1>{{ $patient->name }}</h1><p class="person-meta"><span class="code">{{ $patient->code() }}</span>@if ($patient->dob)<span>{{ trans_choice('visits.edit.years', $patient->dob->age, ['count' => $patient->dob->age]) }}</span>@endif @if ($patient->gender)<span>{{ \Illuminate\Support\Facades\Lang::has('common.gender.'.$patient->gender) ? __('common.gender.'.$patient->gender) : ucfirst($patient->gender) }}</span>@endif<span>{{ $visit->doctor->name }}</span><span>{{ \App\Support\Fmt::date($visit->visited_on) }}</span><span class="badge {{ $done ? 'badge-success' : 'badge-warning' }}">{{ $done ? __('visits.edit.completed') : __('visits.edit.in_progress') }}</span></p></div></div>
  @if ($done)<div class="page-actions"><a class="btn btn-secondary icon-phone" href="{{ route('visits.prescription', $visit) }}" target="_blank" rel="noopener" title="{{ __('visits.edit.prescription') }}"><x-icon name="eye" :size="17" /> <span class="btn-label">{{ __('visits.edit.prescription') }}</span></a><a class="btn btn-secondary icon-phone" href="{{ route('visits.prescription', ['visit' => $visit, 'download' => 1]) }}" title="{{ __('visits.edit.pdf') }}"><x-icon name="download" :size="17" /> <span class="btn-label">{{ __('visits.edit.pdf') }}</span></a>
    <form method="POST" action="{{ route('visits.prescription.send', $visit) }}" class="grow-phone">@csrf<button class="btn btn-primary" type="submit"><x-icon name="mail" :size="17" /> {{ __('visits.edit.email_patient') }}</button></form></div>@endif
</div>
@if ($patient->alerts)<div class="callout warn" style="margin-bottom:18px"><x-icon name="alert" :size="20" /><div><b>{{ __('visits.edit.alerts') }}</b> {{ $patient->alerts }}</div></div>@endif

<div class="grid grid-main">
  <form method="POST" action="{{ route('visits.update', $visit) }}" enctype="multipart/form-data" class="card" data-animate style="--i:1" id="consult" novalidate>
    @csrf @method('PUT')
    <div class="form-section">
      <h3>{{ __('visits.edit.section_notes') }}</h3>
      <div class="fields" style="grid-template-columns:1fr">
        <div class="field"><label class="label" for="complaint">{{ __('visits.edit.complaint') }}</label><textarea class="textarea" id="complaint" name="complaint" rows="2">{{ old('complaint', $visit->complaint) }}</textarea></div>
        <div class="field"><label class="label" for="diagnosis">{{ __('visits.edit.diagnosis') }}</label><textarea class="textarea" id="diagnosis" name="diagnosis" rows="4" placeholder="{{ __('visits.edit.diagnosis_ph') }}">{{ old('diagnosis', $visit->diagnosis) }}</textarea></div>
        <div class="field"><label class="label" for="notes">{{ __('visits.edit.notes') }} <span class="opt">{{ __('visits.edit.notes_hint') }}</span></label><textarea class="textarea" id="notes" name="notes" rows="3">{{ old('notes', $visit->notes) }}</textarea></div>
      </div>
    </div>

    <div class="form-section">
      <h3>{{ __('visits.edit.section_rx') }}</h3><p>{{ __('visits.edit.rx_hint') }}</p>
      <div id="meds">
        @php $rows = old('items', $visit->items->map(fn ($i) => $i->only('medicine', 'dosage', 'frequency', 'duration', 'instructions'))->all()) ?: [[]]; @endphp
        @foreach ($rows as $n => $r)
          <div class="med-row"><input class="input med-name" autocomplete="off" autocapitalize="sentences" enterkeyhint="next" name="items[{{ $n }}][medicine]" value="{{ $r['medicine'] ?? '' }}" placeholder="{{ __('visits.edit.medicine_ph') }}" list="meds-list"><input class="input" name="items[{{ $n }}][dosage]" value="{{ $r['dosage'] ?? '' }}" placeholder="{{ __('visits.edit.dose_ph') }}"><input class="input" name="items[{{ $n }}][frequency]" value="{{ $r['frequency'] ?? '' }}" placeholder="{{ __('visits.edit.frequency_ph') }}"><input class="input" name="items[{{ $n }}][duration]" value="{{ $r['duration'] ?? '' }}" placeholder="{{ __('visits.edit.duration_ph') }}"><button type="button" class="btn btn-ghost btn-icon" data-remove aria-label="{{ __('visits.edit.remove') }}"><x-icon name="x" :size="17" /></button><input class="input med-ins" name="items[{{ $n }}][instructions]" value="{{ $r['instructions'] ?? '' }}" placeholder="{{ __('visits.edit.instructions_ph') }}"></div>
        @endforeach
      </div>
      <button type="button" class="btn btn-secondary btn-sm" id="add-med"><x-icon name="plus" :size="15" /> {{ __('visits.edit.add_medicine') }}</button>
      <div class="fields mt-4" style="grid-template-columns:2fr 1fr">
        <div class="field"><label class="label" for="advice">{{ __('visits.edit.advice') }}</label><textarea class="textarea" id="advice" name="advice" rows="3" placeholder="{{ __('visits.edit.advice_ph') }}">{{ old('advice', $visit->advice) }}</textarea></div>
        <div class="field"><label class="label" for="follow_up_on">{{ __('visits.edit.follow_up') }}</label><input class="input" id="follow_up_on" type="date" autocomplete="off" name="follow_up_on" value="{{ old('follow_up_on', $visit->follow_up_on?->toDateString()) }}"></div>
      </div>
    </div>

    <div class="form-section">
      <h3>{{ __('visits.edit.section_docs') }}</h3><p>{{ __('visits.edit.docs_hint') }}</p>
      @foreach ($visit->documents as $doc)<div class="list-item" style="padding:8px 0"><span class="icon-chip"><x-icon name="file-text" :size="17" /></span><div class="grow"><b>{{ $doc->title }}</b><small>{{ $doc->sizeLabel() }}</small></div><a class="btn btn-secondary btn-sm" href="{{ route('documents.show', $doc) }}" target="_blank" rel="noopener">{{ __('visits.edit.view') }}</a></div>@endforeach
      <div id="files" class="mt-3"><div class="file-row"><input class="input" type="text" name="file_titles[]" placeholder="{{ __('visits.edit.file_title_ph') }}"><input class="input" type="file" name="files[]" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx" style="padding-top:9px"><span></span></div></div>
      <button type="button" class="btn btn-secondary btn-sm" id="add-file"><x-icon name="plus" :size="15" /> {{ __('visits.edit.add_file') }}</button>
    </div>

    <div class="form-actions sticky-actions">
      <button type="submit" name="action" value="save" class="btn btn-secondary">{{ __('visits.edit.save') }}</button>
      @unless ($done)<button type="submit" name="action" value="complete" class="btn btn-primary"><x-icon name="check" :size="17" /> {{ __('visits.edit.complete') }}</button>@endunless
    </div>
  </form>

  <aside class="stack" data-animate style="--i:2">
    <section class="card"><div class="card-head"><div><h3>{{ __('visits.edit.previous') }}</h3></div></div>
      <div class="list">@forelse ($previous as $p)<a class="list-item" href="{{ route('visits.edit', $p) }}"><span class="icon-chip"><x-icon name="calendar" :size="17" /></span><div class="grow"><b>{{ \App\Support\Fmt::date($p->visited_on) }}</b><small>{{ \Illuminate\Support\Str::limit($p->diagnosis ?: ($p->complaint ?: __('visits.edit.no_notes')), 70) }}</small></div></a>@empty<x-empty-state icon="file-text" :title="__('visits.edit.first_visit_title')" :text="__('visits.edit.first_visit_text')" />@endforelse</div></section>
    <section class="card card-pad"><dl class="dl"><dt>{{ __('visits.edit.phone') }}</dt><dd>{{ $patient->phone }}</dd><dt>{{ __('visits.edit.email') }}</dt><dd>{{ $patient->email ?: __('visits.edit.not_added') }}</dd><dt>{{ __('visits.edit.first_visit') }}</dt><dd>{{ $patient->first_visit_on ? \App\Support\Fmt::date($patient->first_visit_on) : '-' }}</dd></dl>
      @unless ($patient->email)<div class="callout info mt-4 email-hint"><x-icon name="mail" :size="18" /><div><p>{{ __('visits.edit.add_email') }}</p><a class="card-link" href="{{ route('patients.edit', $patient) }}">{{ __('visits.edit.edit_details') }} <x-icon name="arrow-right" :size="15" /></a></div></div>@endunless</section>
  </aside>
</div>
<datalist id="meds-list"><option>Paracetamol 500mg</option><option>Ibuprofen 400mg</option><option>Amoxicillin 500mg</option><option>Azithromycin 500mg</option><option>Omeprazole 20mg</option><option>Cetirizine 10mg</option><option>Metformin 500mg</option><option>Vitamin D3</option></datalist>
@endsection
@push('scripts')
<script>
(function () {
  var meds = document.getElementById('meds');
  function renumber() { [].forEach.call(meds.children, function (row, n) { [].forEach.call(row.querySelectorAll('input'), function (i) { i.name = i.name.replace(/items\[\d+\]/, 'items[' + n + ']'); }); }); }
  document.getElementById('add-med').addEventListener('click', function () {
    var c = meds.lastElementChild.cloneNode(true); [].forEach.call(c.querySelectorAll('input'), function (i) { i.value = ''; }); meds.appendChild(c); renumber(); c.querySelector('input').focus();
  });
  meds.addEventListener('click', function (e) { var b = e.target.closest('[data-remove]'); if (!b) return; var row = b.closest('.med-row'); if (meds.children.length > 1) { row.remove(); renumber(); } else { [].forEach.call(row.querySelectorAll('input'), function (i) { i.value = ''; }); } });
  document.getElementById('add-file').addEventListener('click', function () { var f = document.getElementById('files'); var c = f.firstElementChild.cloneNode(true); [].forEach.call(c.querySelectorAll('input'), function (i) { i.value = ''; }); f.appendChild(c); });
})();
</script>
@endpush
