<?php

namespace AppKit\Formulate\Schema;

use AppKit\UI\Components\Alert;
use Illuminate\Support\HtmlString;

class Component {
    private $component;

    public function __construct(public $componentName, $options = [])
    {
        $this->component = $componentName::make($options);
    }

    public function __call($name, $arguments)
    {
        return $this->component->$name(...$arguments);
    }

    public function render()
    {
        return new HtmlString($this->component->__toString());
    }
}
