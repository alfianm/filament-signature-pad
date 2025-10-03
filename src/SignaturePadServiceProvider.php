<?php

namespace Alfianm\FilamentSignaturePad;

use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\ServiceProvider;

class SignaturePadServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Load views
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'filament-signature-pad');

        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_START,
            fn (): string => <<<'HTML'
<script>
(() => {
    if (typeof window === 'undefined') {
        return;
    }

    if (typeof window.MutationObserver === 'undefined') {
        window.__filamentSignaturePadMutationObserverPatched = true;

        console.warn('[filament-signature-pad] MutationObserver is unavailable in this environment.');

        return;
    }

    if (window.__filamentSignaturePadMutationObserverPatched) {
        return;
    }

    const originalObserve = window.MutationObserver.prototype.observe;

    window.MutationObserver.prototype.observe = function patchedObserve(target, options) {
        if (typeof Node !== 'undefined' && ! (target instanceof Node)) {
            console.warn('[filament-signature-pad] MutationObserver.observe() skipped because target is not a DOM Node.', target);

            return this;
        }

        if (! target) {
            console.warn('[filament-signature-pad] MutationObserver.observe() skipped because the target is falsy.', target);

            return this;
        }

        try {
            return originalObserve.call(this, target, options ?? {});
        } catch (error) {
            console.warn('[filament-signature-pad] MutationObserver.observe() failed. This call will be ignored.', { target, options, error });

            return this;
        }
    };

    window.__filamentSignaturePadMutationObserverPatched = true;
})();
</script>
HTML,
        );

        // Register assets (publishable JS/CSS)
        FilamentAsset::register([
            Js::make('signature-pad-library', 'https://cdn.jsdelivr.net/npm/signature_pad@4.2.0/dist/signature_pad.umd.min.js'),
            Js::make('signature-pad', __DIR__.'/../public/js/signature-pad.js'),
        ], 'alfianm/filament-signature-pad');
    }
}
