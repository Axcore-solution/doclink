<nav class="tabs" aria-label="{{ __('accounting.period') }}">
  @foreach (\App\Support\Period::optionLabels() as $key => $label)
    <a href="{{ request()->fullUrlWithQuery(['period' => $key]) }}" class="{{ $period->key === $key ? 'active' : '' }}" @if ($period->key === $key) aria-current="page" @endif>{{ $label }}</a>
  @endforeach
</nav>
