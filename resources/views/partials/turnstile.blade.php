@if(! app()->environment('testing') && config('services.turnstile.enabled', true) && ! empty(config('services.turnstile.site_key')))
    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endonce

    <div class="my-2">
        <div
            class="cf-turnstile"
            data-sitekey="{{ config('services.turnstile.site_key') }}"
            data-theme="{{ $theme ?? 'light' }}"
        ></div>
        @error('cf-turnstile-response')
            <p class="mt-1.5 text-xs font-semibold text-rose-500">{{ $message }}</p>
        @enderror
    </div>
@endif
