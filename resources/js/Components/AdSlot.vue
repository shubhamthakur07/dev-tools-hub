<script setup>
defineProps({
    variant: {
        type: String,
        default: 'horizontal', // 'horizontal' | 'sidebar'
    },
    label: {
        type: String,
        default: 'Advertisement',
    },
});
</script>

<template>
    <!-- Ad Slot -->
    <div
        :class="[
            'rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-slate-100/70 dark:bg-slate-900/60 flex flex-col items-center justify-center text-center text-xs text-slate-400 dark:text-slate-500 select-none overflow-hidden',
            variant === 'horizontal' ? 'w-full min-h-[90px] py-4 px-6' : 'w-full min-h-[250px] p-4',
        ]"
    >
        <span class="uppercase tracking-wider font-medium text-[10px] mb-1">{{ label }}</span>
        <span>Google AdSense {{ variant === 'horizontal' ? '728x90 / Responsive' : '300x250 / Sidebar' }}</span>
    </div>
</template>
