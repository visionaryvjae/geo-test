<?php

namespace App\View\Components;

use Illuminate\View\Component;

class TextareaInput extends Component
{
    public $name;
    public $id;
    public $rows;
    public $class;
    public $placeholder;

    /**
     * Create a new component instance.
     */
    public function __construct($name = '', $id = '', $rows = '5', $class = '', $placeholder = '')
    {
        $this->name = $name;
        $this->id = $id ?: $name; // fallback to name if id not provided
        $this->rows = $rows;
        $this->class = $class;
        $this->placeholder = $placeholder;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.textarea-input');
    }
}