<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Input extends Component
{
    public $type;
    public $label;
    public $model;
    public $placeholder;

    public function __construct($type = 'text', $label = '', $model = '', $placeholder = '')
    {
        $this->type = $type;
        $this->label = $label;
        $this->model = $model;
        $this->placeholder = $placeholder;
    }

    public function render()
    {
        return view('components.form.input');
    }
}
