<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Input extends Component
{
    public $label;

    public $type;

    public $id;

    public $wireModel;

    public $placeholder;

    public $required;

    public $step;

    public $min;

    public $value;

    public $existingIcon;

    public function __construct(
        $label = '',
        $type = 'text',
        $id = null,
        $wireModel = null,
        $placeholder = '',
        $required = false,
        $step = null,
        $min = null,
        $value = null,
        $existingIcon = null
    ) {
        $this->label = $label;
        $this->type = $type;
        $this->id = $id;
        $this->wireModel = $wireModel;
        $this->placeholder = $placeholder;
        $this->required = $required;
        $this->step = $step;
        $this->min = $min;
        $this->value = $value;
        $this->existingIcon = $existingIcon;
    }

    public function render(): View|Closure|string
    {
        return view('components.form.input');
    }
}
