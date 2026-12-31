<div {{ $attributes->merge(['class' => 'w-full overflow-x-auto rounded-xl border border-border bg-card']) }}>
    <table class="w-full text-left text-sm text-foreground">
        {{ $slot }}
    </table>
</div>
