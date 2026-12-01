@php
// $data = $schema->data;
@endphp
{{-- <x-formulate::form :$data :attributes="$schema->getComponentAttributes()"> --}}
<x-dynamic-component component="formulate::form" :attributes="$schema->getComponentAttributes()">
    @foreach ($schema->fields as $field)
        @if (get_class($field) == 'AppKit\Formulate\Schema\Component')
        {{ $field->render() }}
        @else
        <x-dynamic-component :component="$field->component" :attributes="$field->getComponentAttributes()" />
        @endif
    @endforeach

    <x-formulate::submit label="Submit" />
</x-dynamic-component>
{{-- </x-formulate::form> --}}
