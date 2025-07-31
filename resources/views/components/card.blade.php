@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'bg-white dark:bg-zinc-800 shadow-sm border border-gray-200 dark:border-zinc-700
    rounded-lg ' . $class]) }}>
    {{ $slot }}
</div>