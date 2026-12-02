@extends('layouts.app')
@section('title', 'Doctors')
@section('content')
@php $owner = auth()->user()->hasRole('owner'); @endphp
<div class="page-head" data-animate>
  <div><h1>Doctors</h1><p>Every doctor gets a public page where patients can see their profile and book a time.</p></div>
  @if ($owner)<div class="page-actions"><a href="{{ route('doctors.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> Add doctor</a></div>@endif
</div>
@if ($doctors->isEmpty())
  <div class="card"><x-empty-state icon="user-check" title="Add your first doctor" text="Their profile, timings and booking calendar go live on a public link you can share."><a class="btn btn-primary" href="{{ route('doctors.create') }}">Add doctor</a></x-empty-state></div>
@else
<div class="grid grid-2">
  @foreach ($doctors as $i => $d)
    <article class="card card-pad lift" data-animate style="--i:{{ $i + 1 }};{{ $d->active ? '' : 'opacity:.7' }}">
      <div style="display:flex;gap:16px;align-items:flex-start">
        @if ($d->photoUrl())<img src="{{ $d->photoUrl() }}" alt="" style="width:72px;height:72px;border-radius:20px;object-fit:cover">@else<x-avatar :name="$d->name" size="lg" style="width:72px;height:72px;border-radius:20px" />@endif
        <div style="min-width:0;flex:1"><h3>{{ $d->name }}</h3><p class="muted" style="font-size:13px">{{ $d->specialty ?: 'No specialty set' }}{{ $d->qualification ? ' · '.$d->qualification : '' }}</p>
          <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px"><span class="badge plain {{ $d->active ? 'badge-success' : 'badge-neutral' }}">{{ $d->active ? 'Live' : 'Hidden' }}</span>@if ($d->accepts_online)<span class="badge plain badge-info">Online</span>@endif<span class="badge plain badge-neutral">{{ $d->slot_minutes }} min slots</span></div></div>
      </div>
      <div class="field mt-4"><span class="label">Public booking link</span>
        <div style="display:flex;gap:8px"><input class="input" style="height:38px" readonly value="{{ route('doctor.public', $d->slug) }}" onclick="this.select()" aria-label="Public link"><a class="btn btn-secondary btn-sm" style="height:38px" href="{{ route('doctor.public', $d->slug) }}" target="_blank" rel="noopener"><x-icon name="external" :size="15" /></a></div></div>
      <div class="field mt-3"><span class="label">Calendar feed <span class="opt">(Google / Outlook: "add by URL")</span></span>
        <input class="input" style="height:38px" readonly value="{{ route('calendar.feed', $d->calendar_token) }}" onclick="this.select()" aria-label="Calendar feed"></div>
      <div class="row-actions mt-4" style="justify-content:flex-start">
        @if ($owner || $d->user_id === auth()->id())<a class="btn btn-secondary btn-sm" href="{{ route('doctors.edit', $d) }}"><x-icon name="edit" :size="15" /> Edit profile and timings</a>@endif
        @if ($owner)<form method="POST" action="{{ route('doctors.destroy', $d) }}">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm" type="submit">{{ $d->active ? 'Hide from booking' : 'Show again' }}</button></form>@endif
      </div>
    </article>
  @endforeach
</div>
@endif
@endsection
