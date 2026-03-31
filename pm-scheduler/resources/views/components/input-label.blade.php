@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-bold text-sm text-[#083338]']) }}>
    {{ $value ?? $slot }}
</label>