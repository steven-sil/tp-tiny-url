<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-block rounded border border-red-600 bg-red-600 px-12 py-3 text-sm font-medium text-white hover:bg-transparent hover:text-red-600 focus:outline-none focus:ring active:text-red-500']) }}>
    {{ $slot }}
</button>
