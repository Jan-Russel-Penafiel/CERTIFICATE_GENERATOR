@props(['disabled' => false])

<input
    @disabled($disabled)
    {{ $attributes->merge([
        'class' => 'mt-2 field-input disabled:cursor-not-allowed disabled:bg-[#FBF8F1] disabled:text-[#1F2933]/60',
    ]) }}
>
