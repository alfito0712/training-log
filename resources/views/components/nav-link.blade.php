@props(['active'])

<a {{ $attributes->merge([
    'class' => $active
        ? 'inline-flex items-center px-1 pt-1 border-b-2 border-lime-400 text-lime-400 text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out'
        : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-gray-400 text-sm font-medium leading-5 hover:text-lime-400 hover:border-lime-400 focus:outline-none transition duration-150 ease-in-out'
]) }}>
    {{ $slot }}
</a>
