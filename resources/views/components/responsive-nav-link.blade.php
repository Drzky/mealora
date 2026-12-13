@props(['active' => false])

<a
    {{ $attributes->class([
        'block w-full ps-3 pe-4 py-2 border-l-4 text-start text-base font-medium transition duration-150 ease-in-out',
        'border-blue-500 text-blue-700 bg-blue-50' => $active,
        'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' => !$active,
    ]) }}
>
    {{ $slot }}
</a>