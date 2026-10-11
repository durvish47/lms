@props([
    'rows' => 3,
])

<div {{ $attributes->merge(['class' => 'space-y-3']) }} aria-hidden="true">
    @for($i = 0; $i < $rows; $i++)
        <div class="ui-surface p-4">
            <div class="flex items-center gap-4">
                <div class="ui-skeleton h-12 w-12 rounded-2xl"></div>
                <div class="min-w-0 flex-1 space-y-2">
                    <div class="ui-skeleton-line h-4 w-2/3"></div>
                    <div class="ui-skeleton-line h-3 w-1/2"></div>
                </div>
                <div class="ui-skeleton-line h-9 w-24 rounded-xl"></div>
            </div>
        </div>
    @endfor
</div>
