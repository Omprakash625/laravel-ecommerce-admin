@props(['disabled'=>false])

<input @disabled($disabled)
{{ $attributes->merge([
'class' => '
w-full px-3 py-2
border border-gray-300
rounded-lg
shadow-sm
focus:ring-2 focus:ring-indigo-500
focus:border-indigo-500
transition
'
]) }}>