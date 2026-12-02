@extends('layouts.app')
@section('title', 'Consultation')
@push('head')<style>
.med-row{display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;gap:8px;align-items:start;margin-bottom:10px}
.med-row .input{height:40px}
.med-ins{grid-column:1 / -2}
.file-row{display:grid;grid-template-columns:1fr 1.4fr auto;gap:8px;align-items:center;margin-bottom:8px}
@media (max-width:760px){.med-row{grid-template-columns:1fr 1fr}.med-row .med-name{grid-column:1/-1}.med-ins{grid-column:1/-1}.file-row{grid-template-columns:1fr}}
</style>@endpush
@section('content')
@php $done = $visit->isCompleted(); @endphp
<a href="{{ route('patients.show', $patient) }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ $patient->name }}</a>
<div class="page-head" data-animate>
  <div style="display:flex;align-items:center;gap:14px"><x-avatar :name="$patient->name" size="lg" />
    <div><h1>{{ $patient->name }}</h1><p style="display:flex;gap:10px;align-items:center;flex-wrap:wrap"><span class="code">{{ $patient->code() }}</span>@if ($patient->dob)<span>{{ $patient->dob->age }} yrs</span>@endif @if ($patient->gender)<span>{{ ucfirst($patient->gender) }}</span>@endif<span>· {{ $visit->doctor->name }} · {{ $visit->visited_on->format('M j, Y') }}</span><span class="badge {{ $done ? 'badge-success' : 'badge-warning' }}">{{ $done ? 'Completed' : 'In progress' }}</span></p></div></div>
  @if ($done)<div class="page-actions"><a class="btn btn-secondary" href="{{ route('visits.prescription', $visit) }}" target="_blank" rel="noopener"><x-icon name="eye" :size="17" /> Prescription</a><a class="btn btn-secondary" href="{{ route('visits.prescription', ['visit' => $visit, 'download' => 1]) }}"><x-icon name="download" :size="17" /> PDF</a>
    <form method="POST" action="{{ route('visits.prescription.send', $visit) }}">@csrf<button class="btn btn-primary" type="submit"><x-icon name="mail" :size="17" /> Email to patient</button></form></div>@endif
</div>
@if ($patient->alerts)<div class="callout warn" style="margin-bottom:18px"><x-icon name="alert" :size="20" /><div><b>Medical alerts:</b> {{ $patient->alerts }}</div></div>@endif

<div class="grid grid-main">
  <form method="POST" action="{{ route('visits.update', $visit) }}" enctype="multipart/form-data" class="card" data-animate style="--i:1" id="consult" novalidate>
    @csrf @method('PUT')
    <div class="form-section">
      <h3>Clinical notes</h3>
      <div class="fields" style="grid-template-columns:1fr">
        <div class="field"><label class="label" for="complaint">Complaint / reason for visit</label><textarea class="textarea" id="complaint" name="complaint" rows="2">{{ old('complaint', $visit->complaint) }}</textarea></div>
        <div class="field"><label class="label" for="diagnosis">Diagnosis</label><textarea class="textarea" id="diagnosis" name="diagnosis" rows="4" placeholder="What the doctor found">{{ old('diagnosis', $visit->diagnosis) }}</textarea></div>
        <div class="field"><label class="label" for="notes">Private notes <span class="opt">(not printed on the prescription)</span></label><textarea class="textarea" id="notes" name="notes" rows="3">{{ old('notes', $visit->notes) }}</textarea></div>
      </div>
    </div>

    <div class="form-section">
      <h3>Prescription</h3><p>Each medicine on its own line. It prints on the clinic letterhead.</p>
      <div id="meds">
        @php $rows = old('items', $visit->items->map(fn ($i) => $i->only('medicine', 'dosage', 'frequency', 'duration', 'instructions'))->all()) ?: [[]]; @endphp
        @foreach ($rows as $n => $r)
          <div class="med-row"><input class="input med-name" name="items[{{ $n }}][medicine]" value="{{ $r['medicine'] ?? '' }}" placeholder="Medicine, e.g. Amoxicillin 500mg" list="meds-list"><input class="input" name="items[{{ $n }}][dosage]" value="{{ $r['dosage'] ?? '' }}" placeholder="Dose"><input class="input" name="items[{{ $n }}][frequency]" value="{{ $r['frequency'] ?? '' }}" placeholder="e.g. 3 times a day"><input class="input" name="items[{{ $n }}][duration]" value="{{ $r['duration'] ?? '' }}" placeholder="e.g. 5 days"><button type="button" class="btn btn-ghost btn-icon" data-remove aria-label="Remove"><x-icon name="x" :size="17" /></button><input class="input med-ins" name="items[{{ $n }}][instructions]" value="{{ $r['instructions'] ?? '' }}" placeholder="Instructions, e.g. after meals"></div>
        @endforeach
      </div>
      <button type="button" class="btn btn-secondary btn-sm" id="add-med"><x-icon name="plus" :size="15" /> Add medicine</button>
      <div class="fields mt-4" style="grid-template-columns:2fr 1fr">
        <div class="field"><label class="label" for="advice">Advice / instructions</label><textarea class="textarea" id="advice" name="advice" rows="3" placeholder="Rest, diet, precautions...">{{ old('advice', $visit->advice) }}</textarea></div>
        <div class="field"><label class="label" for="follow_up_on">Follow-up on</label><input class="input" id="follow_up_on" type="date" name="follow_up_on" value="{{ old('follow_up_on', $visit->follow_up_on?->toDateString()) }}"></div>
      </div>
    </div>

    <div class="form-section">
      <h3>Lab reports and documents</h3><p>Upload test results, scans or letters. They are added to this patient's file (PDF, JPG, PNG, up to 10 MB each).</p>
      @foreach ($visit->documents as $doc)<div class="list-item" style="padding:8px 0"><span class="icon-chip"><x-icon name="file-text" :size="17" /></span><div class="grow"><b>{{ $doc->title }}</b><small>{{ $doc->sizeLabel() }}</small></div><a class="btn btn-secondary btn-sm" href="{{ route('documents.show', $doc) }}" target="_blank" rel="noopener">View</a></div>@endforeach
      <div id="files" class="mt-3"><div class="file-row"><input class="input" type="text" name="file_titles[]" placeholder="Title, e.g. Blood test"><input class="input" type="file" name="files[]" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx" style="padding-top:9px"><span></span></div></div>
      <button type="button" class="btn btn-secondary btn-sm" id="add-file"><x-icon name="plus" :size="15" /> Add another file</button>
    </div>

    <div class="form-actions" style="position:sticky;bottom:0">
      <button type="submit" name="action" value="save" class="btn btn-secondary">Save</button>
      @unless ($done)<button type="submit" name="action" value="complete" class="btn btn-primary"><x-icon name="check" :size="17" /> Complete visit and send prescription</button>@endunless
    </div>
  </form>

  <aside class="stack" data-animate style="--i:2">
    <section class="card"><div class="card-head"><div><h3>Previous visits</h3></div></div>
      <div class="list">@forelse ($previous as $p)<a class="list-item" href="{{ route('visits.edit', $p) }}"><span class="icon-chip"><x-icon name="calendar" :size="17" /></span><div class="grow"><b>{{ $p->visited_on->format('M j, Y') }}</b><small>{{ \Illuminate\Support\Str::limit($p->diagnosis ?: ($p->complaint ?: 'No notes'), 70) }}</small></div></a>@empty<x-empty-state icon="file-text" title="First visit" text="No earlier visits in this file." />@endforelse</div></section>
    <section class="card card-pad"><dl class="dl"><dt>Phone</dt><dd>{{ $patient->phone }}</dd><dt>Email</dt><dd>{{ $patient->email ?: 'Not added' }}</dd><dt>First visit</dt><dd>{{ $patient->first_visit_on?->format('M j, Y') }}</dd></dl>
      @unless ($patient->email)<p class="muted mt-3" style="font-size:12.5px">Add the patient's email so the prescription can be sent. <a class="card-link" href="{{ route('patients.edit', $patient) }}">Edit details</a></p>@endunless</section>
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
