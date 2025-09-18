<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MoneyForm extends Component
{
    public $type, $route;
    /**
     * Create a new component instance.
     */
    public function __construct($type, $route)
    {
        $this->type = $type;
        $this->route = $route;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.money-form');
    }
}
