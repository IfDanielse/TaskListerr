<div x-data="{ motes: @entangle('motes') }" class="absolute inset-0 pointer-events-none z-0">
    <template x-for="mote in motes" :key="mote.id">
        <div
            class="mote"
            :style="`
                top: ${mote.top}%;
                left: ${mote.left}%;
                animation-delay: ${mote.delay}s;
                animation-duration: ${mote.duration}s;
            `"
        ></div>
    </template>
</div>
