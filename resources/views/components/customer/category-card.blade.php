@props([
    'category',
])

<a
    href="{{ route('catalog') }}?category={{ $category->id }}"
    {{ $attributes->merge(['class' => 'card group flex items-center gap-4 p-4 transition-all hover:-translate-y-0.5 hover:shadow-raised']) }}
>
    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-forest-800 text-white transition-colors group-hover:bg-pine-600">
        <x-ui.icon name="{{ $category->icon ?? 'package' }}" size="md"/>
    </span>
    <span class="min-w-0 flex-1">
        <span class="block truncate font-semibold text-charcoal-900 group-hover:text-forest-700">
            {{ $category->name }}
        </span>
        <span class="mt-0.5 block text-xs font-medium text-moss-500 tabular">
            {{ $category->products_count ?? $category->products()->count() }} item
        </span>
    </span>
    <x-ui.icon name="chevron-right" size="sm" class="shrink-0 text-moss-400 transition-transform group-hover:translate-x-0.5"/>
</a>
