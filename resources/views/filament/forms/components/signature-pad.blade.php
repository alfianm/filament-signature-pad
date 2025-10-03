@php
    $fieldWrapperView = $getFieldWrapperView();
    $isDisabled = $isDisabled();
    $statePath = $getStatePath();
    $height = $getHeight();
    $downloadPadding = $getDownloadPadding();
@endphp

<x-dynamic-component :component="$fieldWrapperView" :field="$field">
    <div
        x-data="signaturePadComponent('{{ $getPenColor() }}', '{{ $getBackgroundColor() }}', {{ $downloadPadding }})"
        x-init="initSignaturePad"
        class="space-y-2"
    >
        <x-filament::input.wrapper
            :disabled="$isDisabled"
            :valid="! $errors->has($statePath)"
            :attributes="
                \Filament\Support\prepare_inherited_attributes($getExtraAttributeBag())
                    ->class(['fi-fo-signature-pad'])
            "
        >
            <div
                x-ref="canvasContainer"
                wire:ignore
                class="relative w-full"
                style="height: {{ $height }}"
            >
                <canvas
                    x-ref="canvas"
                    class="absolute inset-0 h-full w-full"
                    style="touch-action: none;"
                ></canvas>
            </div>
        </x-filament::input.wrapper>

        <input type="hidden" x-ref="input" {{ $applyStateBindingModifiers('wire:model') }}="{{ $statePath }}" />

        <div class="flex gap-2">
            <x-filament::button type="button" color="gray" x-on:click="clearPad">{{ __('Clear') }}</x-filament::button>
            <x-filament::button type="button" color="gray" x-on:click="downloadImage">{{ __('Download') }}</x-filament::button>
        </div>
    </div>
</x-dynamic-component>
