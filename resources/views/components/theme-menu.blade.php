{{-- Three-way System / Light / Dark control (lives in the account menu). --}}
<div class="theme-seg" role="group" aria-label="{{ __('app.theme.label') }}">
  <button type="button" data-theme-set="system" aria-pressed="false"><x-icon name="monitor" :size="17" />{{ __('app.theme.system') }}</button>
  <button type="button" data-theme-set="light" aria-pressed="false"><x-icon name="sun" :size="17" />{{ __('app.theme.light') }}</button>
  <button type="button" data-theme-set="dark" aria-pressed="false"><x-icon name="moon" :size="17" />{{ __('app.theme.dark') }}</button>
</div>
