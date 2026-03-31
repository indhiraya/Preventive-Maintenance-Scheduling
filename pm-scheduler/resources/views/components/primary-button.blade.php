<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-2 px-4 rounded'
]) }}>
    {{ $slot }}
</button>