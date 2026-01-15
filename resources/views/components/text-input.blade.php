@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-wedding-gold focus:ring-wedding-gold rounded-md shadow-sm']) }}>
