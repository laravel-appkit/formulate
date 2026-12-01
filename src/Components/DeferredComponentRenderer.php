<?php

namespace AppKit\Formulate\Components;

use AppKit\UI\Components\Button;
use AppKit\UI\Components\Alert;
use AppKit\UI\Components\Modal;
use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;

/** @package AppKit\Formulate\Components */
class DeferredComponentRenderer extends Component
{
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|\Closure|string
     */
    public function render()
    {
        return function ($data) {
            $data['slot'] = '';

            return Modal::make()
                ->name('name')
                ->title('The Title')
                ->body('This is my modal content')
                ->open(true)
                ->preRender(function ($component) {
                    $component['title'] .= ' Changed';

                    return $component;
                })
                ->postRender(function ($html) {
                    $html = '<div class="wrapping-this-now">' . $html . '</div>';

                    return $html;
                })
                ->actions([
                    Button::make()
                        ->color('accent')
                        ->id('testing123')
                        ->slot('Button 1')
                        ->preRender(function ($data) {
                            $data['id'] = strtoupper($data['id']);

                            return $data;
                        }),

                    Button::make()
                        ->color('accent')
                        ->id('testing1234')
                        ->slot('Button 2')
                        ->postRender(function ($html) {
                            $html = strtoupper($html);

                            return $html;
                        })
                ]);
        };
    }
}
