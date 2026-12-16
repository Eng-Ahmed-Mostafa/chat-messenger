@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'a-ok']) }}>
        {{ $status }}
    </div>
@endif
