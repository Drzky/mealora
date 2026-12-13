@props(['href' => '#', 'active' => false])

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'block w-full px-4 py-2 text-start text-sm leading-5 transition duration-150 ease-in-out',
        'bg-gray-100 text-gray-900' => $active,
        'text-gray-700 hover:bg-gray-100 hover:text-gray-900' => !$active,
    ]) }}
>
    {{ $slot }}
</a>