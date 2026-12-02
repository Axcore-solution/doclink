<nav class="tabs" aria-label="Period">
  @foreach (\App\Support\Period::OPTIONS as $key => $label)
    <a href="{{ request()->fullUrlWithQuery(['period' => $key]) }}" class="{{ $period->key === $key ? 'active' : '' }}" @if ($period->key === $key) aria-current="page" @endif>{{ $label }}</a>
  @endforeach
</nav>
