{{-- Quick light/dark switch (icon button). The pressed label is kept in sync by app.js / the landing script. --}}
<button type="button" {{ $attributes->merge(['class' => 'btn btn-ghost btn-icon theme-btn']) }} data-theme-toggle data-label-dark="{{ __('app.theme.to_dark') }}" data-label-light="{{ __('app.theme.to_light') }}" aria-label="{{ __('app.theme.to_dark') }}" title="{{ __('app.theme.to_dark') }}" aria-pressed="false">
  <x-icon name="moon" :size="19" class="i-moon" /><x-icon name="sun" :size="19" class="i-sun" />
</button>
