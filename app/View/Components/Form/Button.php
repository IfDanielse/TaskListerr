<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    public $type;
    public $color;
    public $full;

    public function __construct($type = 'button', $color = 'blue', $full = true)
    {
        $this->type = $type;
        $this->color = $color;
        $this->full = $full;
    }

    public function render()
    {
        return view('components.form.button');
    }
}
