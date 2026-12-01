<?php

namespace AppKit\Formulate\Schema;

use Illuminate\Support\HtmlString;
use Illuminate\View\ComponentAttributeBag;

class Input
{
    public $label = '';

    public $component = 'formulate::input';

    public $rules = [];

    public function __construct(public $name)
    {

    }

    public function label($label)
    {
        $this->label = $label;

        return $this;
    }

    public function required()
    {
        $this->rules[] = 'required';

        return $this;
    }

    public function rules($rules)
    {
        $this->rules = array_merge($this->rules, $rules);

        return $this;
    }

    public function getComponentSlot()
    {
        return new HtmlString('');
    }

    public function getComponentAttributes()
    {
        return new ComponentAttributeBag([
            'name' => $this->name,
            'label' => $this->label,
        ]);
    }
}
