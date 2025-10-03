<?php

namespace Alfianm\FilamentSignaturePad\Forms\Components;

use Filament\Forms\Components\Field;

class SignaturePad extends Field
{
    protected string $view = 'filament-signature-pad::filament.forms.components.signature-pad';

    protected ?string $penColor = null;
    protected ?string $backgroundColor = null;
    protected string $height = '14rem';
    protected int $downloadPadding = 12;

    protected function setUp(): void
    {
        parent::setUp();

        $this->columnSpanFull();
    }

    public function penColor(string $color): static
    {
        $this->penColor = $color;
        return $this;
    }

    public function backgroundColor(string $color): static
    {
        $this->backgroundColor = $color;
        return $this;
    }

    public function getPenColor(): ?string
    {
        return $this->penColor ?? 'black';
    }

    public function getBackgroundColor(): ?string
    {
        return $this->backgroundColor ?? 'rgba(0,0,0,0)';
    }

    public function height(string $height): static
    {
        $this->height = $height;

        return $this;
    }

    public function getHeight(): string
    {
        return $this->height;
    }

    public function downloadPadding(int $padding): static
    {
        $this->downloadPadding = max($padding, 0);

        return $this;
    }

    public function getDownloadPadding(): int
    {
        return $this->downloadPadding;
    }
}
