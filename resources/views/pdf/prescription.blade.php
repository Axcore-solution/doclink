<!DOCTYPE html>
<html lang="{{ \Axcore\CoreSaas\Support\Locales::htmlLang() }}">
<head>
<meta charset="utf-8">
<style>
@include('core-saas::pdf.partials.doc-styles')
.rx-mark{font-size:26pt;line-height:26pt;font-weight:700;color:{{ $primary }}}
.hdr td{vertical-align:top}
.rule{height:.5mm;background:{{ $primary }};margin:5mm 0 4mm}
.items th{background:{{ $tint }};font-size:6.8pt;letter-spacing:.25mm;text-transform:uppercase;text-align:left;padding:2mm 2.4mm;color:#2b3147;line-height:9pt}
.items td{padding:2.2mm 2.4mm;border-bottom:.2mm solid #eceef5;font-size:8.6pt;line-height:11.5pt}
.items .n{width:7mm;color:#8a90a6}
.blk{margin-top:5mm}
.blk .t{font-size:6.8pt;font-weight:600;letter-spacing:.3mm;text-transform:uppercase;color:#8a90a6;line-height:9pt}
.blk p{font-size:8.8pt;line-height:12.5pt;margin:.8mm 0 0;color:#10142a}
.sig{margin-top:16mm}.sigline{border-top:.35mm solid #10142a;width:60mm;padding-top:1mm;font-size:7.6pt;line-height:10pt}
</style>
</head>
<body>
<div class="accent-bar"><div class="tip"></div></div>
<div class="doc-footer"><table><tr><td><b>{{ $org->name }}</b>@if ($org->address) &nbsp;·&nbsp; {{ $org->address }}@endif @if ($org->phone) &nbsp;·&nbsp; {{ $org->phone }}@endif</td></tr><tr><td class="faint">{{ __('pdf.issued_by', ['doctor' => $doctor->name]) }} &nbsp;·&nbsp; {{ __('pdf.powered_by') }} &nbsp;·&nbsp; axcore.org</td></tr></table></div>

<table class="hdr"><tr>
  <td style="width:58%">
    @if ($logo)<img src="{{ $logo }}" style="width:{{ $logoBox['w'] }}mm;height:{{ $logoBox['h'] }}mm" alt="">@endif
    <div class="head-org">{{ $org->name }}</div>
    <div class="head-meta">@if ($org->address){{ $org->address }}<br>@endif{{ implode('  ·  ', array_filter([$org->phone, $org->billing_email])) }}</div>
  </td>
  <td style="text-align:right">
    <div style="font-size:13pt;line-height:17pt;font-weight:600;color:#10142a">{{ $doctor->name }}</div>
    @if ($doctor->qualification)<div class="head-meta">{{ $doctor->qualification }}</div>@endif
    @if ($doctor->specialty)<div class="head-meta" style="color:{{ $primary }};font-weight:600">{{ $doctor->specialty }}</div>@endif
    @if ($doctor->registration_no)<div class="head-meta">{{ __('pdf.reg_no', ['no' => $doctor->registration_no]) }}</div>@endif
  </td>
</tr></table>
<div class="rule"></div>

<table><tr>
  <td style="width:60%"><div class="lbl">{{ __('pdf.patient') }}</div><div style="font-size:11pt;line-height:14pt;font-weight:600">{{ $patient->name }}</div>
    <div class="muted" style="font-size:8pt;line-height:11pt">{{ $patient->code() }} · {{ $patient->phone }}@if ($patient->dob) · {{ trans_choice('pdf.age_years', $patient->dob->age, ['count' => $patient->dob->age]) }} @endif @if ($patient->gender) · {{ \Illuminate\Support\Facades\Lang::has('common.gender.'.$patient->gender) ? __('common.gender.'.$patient->gender) : ucfirst($patient->gender) }} @endif</div></td>
  <td style="text-align:right"><div class="lbl">{{ __('pdf.date') }}</div><div style="font-size:10pt;line-height:14pt;font-weight:600">{{ \Axcore\CoreSaas\Support\Pdf::date($visit->visited_on) }}</div></td>
</tr></table>

@if ($visit->complaint)<div class="blk"><div class="t">{{ __('pdf.complaint') }}</div><p>{{ $visit->complaint }}</p></div>@endif
@if ($visit->diagnosis)<div class="blk"><div class="t">{{ __('pdf.diagnosis') }}</div><p style="white-space:pre-line">{{ $visit->diagnosis }}</p></div>@endif

@if ($visit->items->count())
  <div class="blk"><div class="t" style="margin-bottom:1.5mm"><b style="font-size:11pt;color:'#0f8f80'">Rx</b>&nbsp; {{ __('pdf.prescription') }}</div>
    <table class="items"><thead><tr><th class="n">#</th><th>{{ __('pdf.medicine') }}</th><th>{{ __('pdf.dose') }}</th><th>{{ __('pdf.frequency') }}</th><th>{{ __('pdf.duration') }}</th></tr></thead>
      <tbody>@foreach ($visit->items as $i => $item)<tr><td class="n">{{ $i + 1 }}</td><td><b>{{ $item->medicine }}</b>@if ($item->instructions)<div class="muted" style="font-size:7.6pt;line-height:10pt">{{ $item->instructions }}</div>@endif</td><td>{{ $item->dosage }}</td><td>{{ $item->frequency }}</td><td>{{ $item->duration }}</td></tr>@endforeach</tbody></table></div>
@endif

@if ($visit->advice)<div class="blk"><div class="t">{{ __('pdf.advice') }}</div><p style="white-space:pre-line">{{ $visit->advice }}</p></div>@endif
@if ($visit->follow_up_on)<div class="blk"><div class="t">{{ __('pdf.follow_up') }}</div><p><b>{{ \Axcore\CoreSaas\Support\Pdf::date($visit->follow_up_on) }}</b></p></div>@endif

<div class="sig"><div class="sigline"><b>{{ $doctor->name }}</b><br><span class="muted">{{ $doctor->qualification }}</span></div></div>
</body>
</html>
