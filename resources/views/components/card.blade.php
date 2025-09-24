<article {{ $attributes->class(['rounded-md border border-slate-300 bg-white p-4 shadow-sm']) }}>
    {{-- merging base styles and the styles from the blade that inherits this component  --}}
    {{ $slot }}
</article>
