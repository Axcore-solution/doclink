@extends('layouts.app')
@section('title', __('patients.index.title'))
@section('content')
<div class="page-head" data-animate>
  <div><h1>{{ __('patients.index.title') }}</h1><p>{{ __('patients.index.sub', ['count' => \App\Support\Fmt::number($total)]) }}</p></div>
  <div class="page-actions"><x-export-menu dataset="patients" :params="['q' => $q]" /></div>
</div>
<section class="card list-card" data-animate style="--i:1">
  <div class="toolbar">
    <form class="search-inline" method="GET" role="search">
      <x-icon name="search" :size="17" />
      <input type="search" name="q" value="{{ $q }}" placeholder="{{ __('patients.index.search_ph') }}" aria-label="{{ __('patients.index.search_aria') }}" enterkeyhint="search" autocomplete="off">
    </form>
    @if ($q !== '' && $patients->count())<a class="btn btn-ghost" href="{{ route('patients.index') }}">{{ __('patients.index.clear') }}</a>@endif
  </div>
  @if ($patients->count())
    <div class="table-wrap"><table class="table pat-table">
      <thead><tr><th>{{ __('patients.index.col_patient') }}</th><th>{{ __('patients.index.col_id') }}</th><th>{{ __('patients.index.col_phone') }}</th><th>{{ __('patients.index.col_first') }}</th><th class="num">{{ __('patients.index.col_visits') }}</th><th><span class="sr-only">{{ __('patients.index.col_actions') }}</span></th></tr></thead>
      <tbody>@foreach ($patients as $p)
        <tr>
          <td class="primary c-who"><a class="cell-user" href="{{ route('patients.show', $p) }}"><x-avatar :name="$p->name" /><span class="who"><b>{{ $p->name }}</b><small class="c-email">{{ $p->email ?: __('patients.index.no_email') }}</small><small class="m-meta"><span class="tabular">{{ $p->code() }}</span> · {{ $p->phone }} · {{ trans_choice('patients.index.visits_count', $p->visits_count, ['count' => \App\Support\Fmt::number($p->visits_count)]) }}</small></span></a></td>
          <td class="c-id"><span class="code">{{ $p->code() }}</span></td>
          <td class="c-phone nowrap tabular">{{ $p->phone }}</td>
          <td class="c-first nowrap">{{ $p->first_visit_on ? \App\Support\Fmt::date($p->first_visit_on) : '-' }}</td>
          <td class="c-visits num">{{ $p->visits_count }}</td>
          <td class="c-act"><div class="row-actions"><a class="btn btn-ghost btn-sm btn-icon" href="{{ route('patients.card', $p) }}" title="{{ __('patients.index.card') }}" aria-label="{{ __('patients.index.card_for', ['name' => $p->name]) }}"><x-icon name="id-card" :size="17" /></a><a class="btn btn-secondary btn-sm open-btn" href="{{ route('patients.show', $p) }}">{{ __('patients.index.open_file') }} <x-icon name="chevron-right" :size="15" /></a><x-icon name="chevron-right" :size="18" class="row-go" /></div></td>
        </tr>@endforeach</tbody>
    </table></div>
    {{ $patients->links('pagination.gymnast') }}
  @elseif ($q !== '')
    <x-empty-state icon="search" :title="__('patients.index.no_match')" :text="__('patients.index.no_match_text')"><a href="{{ route('patients.index') }}" class="btn btn-secondary">{{ __('patients.index.clear') }}</a></x-empty-state>
  @else
    <x-empty-state icon="users" :title="__('patients.index.empty_title')" :text="__('patients.index.empty_text')"><a href="{{ route('appointments.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> {{ __('patients.index.book') }}</a></x-empty-state>
  @endif
</section>
@endsection
