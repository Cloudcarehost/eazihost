<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserLayout extends Component
{
    public function __construct(public array $meta = [])
    {
    }
    /**
     * Get the view / contents that represents the component.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('layouts.userapp');
    }
}
