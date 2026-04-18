<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    public function __construct(
        public bool $narrow = true,
        public ?bool $showBrand = null,
        public bool $showLayoutFooter = true,
    ) {}

    public function showBrandResolved(): bool
    {
        return $this->showBrand ?? $this->narrow;
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.guest', [
            'narrow' => $this->narrow,
            'showBrand' => $this->showBrandResolved(),
            'showLayoutFooter' => $this->showLayoutFooter,
        ]);
    }
}
