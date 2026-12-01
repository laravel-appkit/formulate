<?php

namespace AppKit\Formulate\Components;

use Illuminate\View\Component;

class SchemaRenderer extends Component
{
    public function __construct(public $schema)
    {

    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|\Closure|string
     */
    public function render()
    {
        return view('formulate::components.schema-renderer');
    }
}
