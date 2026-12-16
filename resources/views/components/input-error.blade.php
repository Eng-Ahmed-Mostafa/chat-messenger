@props(['messages'])

@if ($messages)
    @foreach ((array) $messages as $message)
        <p {{ $attributes->merge(['class' => 'a-err']) }}>{{ $message }}</p>
    @endforeach
@endif
