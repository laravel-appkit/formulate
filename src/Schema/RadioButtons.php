<?php

namespace AppKit\Formulate\Schema;

use Illuminate\View\ComponentAttributeBag;

class RadioButtons extends Input {
    public $component = 'formulate::checkables';

    public $options = [];

    public function options($options)
    {
        $this->options = $options;

        return $this;
    }

    public function getComponentAttributes()
    {
        return new ComponentAttributeBag([
            'name' => $this->name,
            'label' => $this->label,
            'options' => $this->options,
        ]);
    }
}
