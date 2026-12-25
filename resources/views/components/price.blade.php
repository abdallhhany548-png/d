@props(['value'])
<span {{ $attributes->class(['whitespace-nowrap tabular-nums']) }}>{{ number_format((float) $value, 2) }} <span class="text-[0.7em] font-medium opacity-70">EGP</span></span>
