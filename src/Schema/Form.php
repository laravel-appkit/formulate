<?php

namespace AppKit\Formulate\Schema;

use AppKit\Formulate\Facades\Formulate;
use Closure;
use Illuminate\View\ComponentAttributeBag;

class Form
{
    /**
     * The fields that are in the form
     *
     * @var array
     */
    public $fields = [];

    protected $fieldSchemas = [
        'input' => Input::class,
        'select' => Select::class,
        'textarea' => Textarea::class,
        'component' => Component::class,
    ];

    public $submitButtonText = 'Submit';

    public $data = null;

    protected function addField($type, $name)
    {
        $field = new $type($name);

        return tap($field, function ($field) {
            $this->fields[] = $field;
        });
    }

    public function getRules()
    {
        $rules = [];

        foreach ($this->fields as $field) {
            $rules[$field->name] = $field->rules;
        }

        return $rules;
    }

    public function getComponentAttributes()
    {
        return new ComponentAttributeBag([
            'id' => 'fooooozze',
            'method' => 'PUT',
        ]);
    }

    public function setData($data)
    {
        Formulate::populateFormData($data);
    }

    public function component($component, $options = [])
    {
        if ($options instanceof Closure) {
            $options = value($options);
        }

        $field = new Component($component, $options);

        return tap($field, function ($field) {
            $this->fields[] = $field;
        });
    }

    public function __call($name, $arguments)
    {
        if (array_key_exists($name, $this->fieldSchemas)) {
            return $this->addField($this->fieldSchemas[$name], $arguments[0]);
        }

        if (property_exists($this, $name)) {
            $this->{$name} = $arguments;

            return $this;
        }
    }
}
