<button {{ $attributes->merge(['type' => 'button', 'class' => 'a-ghost']) }}>
    {{ $slot }}
</button>
