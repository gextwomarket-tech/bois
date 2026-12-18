<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class StorefrontLayout extends Component
{
    public function __construct(public bool $minimalHeader = false)
    {
    }

    public function render(): View
    {
        return view('layouts.storefront');
    }
}
