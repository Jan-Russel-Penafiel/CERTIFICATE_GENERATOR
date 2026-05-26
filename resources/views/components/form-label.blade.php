@props(['value' => null])

<label {{ $attributes->merge(['class' => 'block text-xs font-bold uppercase tracking-[0.1em] text-[#0B1F3A]/80']) }}>
    {{ $value ?? $slot }}
</label>
