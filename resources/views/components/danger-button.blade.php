<button {{ $attributes->merge(['type' => 'submit', 'class' => 'a-danger']) }}>
    {{ $slot }}
</button>
