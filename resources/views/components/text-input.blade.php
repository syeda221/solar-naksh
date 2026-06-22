@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-[#F9A505] focus:ring-[#F9A505] rounded-md shadow-sm']) !!}>
