@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium font-daysOne text-[#0f2a55] text-sm']) }}>
    {{ $value ?? $slot }}
</label>
