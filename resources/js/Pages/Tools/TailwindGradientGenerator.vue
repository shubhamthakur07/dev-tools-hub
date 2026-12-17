<script setup>
import { ref, computed } from 'vue';
import { Copy, Palette, RefreshCw } from 'lucide-vue-next';
import AppLayout from '../../Layouts/AppLayout.vue';
import SeoHead from '../../Components/SeoHead.vue';
import AdSlot from '../../Components/AdSlot.vue';
import ToolSeoSection from '../../Components/ToolSeoSection.vue';
import { useToast } from '../../composables/useToast';

const props = defineProps({
    seo: Object,
});

const { copyToClipboard } = useToast();

const directions = [
    { label: 'To Right', tw: 'bg-gradient-to-r', css: 'to right' },
    { label: 'To Left', tw: 'bg-gradient-to-l', css: 'to left' },
    { label: 'To Bottom', tw: 'bg-gradient-to-b', css: 'to bottom' },
    { label: 'To Top', tw: 'bg-gradient-to-t', css: 'to top' },
    { label: 'To Bottom Right', tw: 'bg-gradient-to-br', css: 'to bottom right' },
    { label: 'To Bottom Left', tw: 'bg-gradient-to-bl', css: 'to bottom left' },
    { label: 'To Top Right', tw: 'bg-gradient-to-tr', css: 'to top right' },
    { label: 'To Top Left', tw: 'bg-gradient-to-tl', css: 'to top left' },
];

const selectedDirection = ref(directions[4]); // to-br
const fromColor = ref('#6366f1');
const viaColor = ref('#a855f7');
const toColor = ref('#ec4899');
const useVia = ref(true);
const opacity = ref(100);

function hexToRgba(hex, alphaPercent) {
    const clean = hex.replace('#', '');
    const bigint = parseInt(clean, 16);
    const r = (bigint >> 16) & 255;
    const g = (bigint >> 8) & 255;
    const b = bigint & 255;
    const a = (alphaPercent / 100).toFixed(2).replace(/\.00$/, '');
    return alphaPercent < 100 ? `rgba(${r}, ${g}, ${b}, ${a})` : hex;
}

const cssGradient = computed(() => {
    const from = hexToRgba(fromColor.value, opacity.value);
    const to = hexToRgba(toColor.value, opacity.value);
    if (useVia.value) {
        const via = hexToRgba(viaColor.value, opacity.value);
        return `linear-gradient(${selectedDirection.value.css}, ${from}, ${via}, ${to})`;
    }
    return `linear-gradient(${selectedDirection.value.css}, ${from}, ${to})`;
});

const tailwindClasses = computed(() => {
    const opSuffix = opacity.value < 100 ? `/${opacity.value}` : '';
    const parts = [
        selectedDirection.value.tw,
        `from-[${fromColor.value}]${opSuffix}`,
    ];
    if (useVia.value) {
        parts.push(`via-[${viaColor.value}]${opSuffix}`);
    }
    parts.push(`to-[${toColor.value}]${opSuffix}`);
    return parts.join(' ');
});

const cssCode = computed(() => `background-image: ${cssGradient.value};`);

function randomize() {
    const randHex = () =>
        '#' +
        Math.floor(Math.random() * 16777215)
            .toString(16)
            .padStart(6, '0');
    fromColor.value = randHex();
    viaColor.value = randHex();
    toColor.value = randHex();
}

const seoIntro =
    'Gradients add depth, hierarchy, and visual polish to modern web interfaces, hero sections, and call-to-action buttons. Our Tailwind CSS Gradient Generator lets you design multi-stop gradients interactively and export both arbitrary-value Tailwind utility classes and standard CSS linear-gradient code.';

const howToUse = [
    'Select a gradient direction (such as To Bottom Right or To Right) from the direction selector.',
    'Pick your From, Via (optional middle stop), and To colors using the color pickers.',
    'Adjust the opacity slider if you need translucent overlays for hero images or glassmorphism.',
    'Click "Copy Tailwind" for ready-to-use utility classes or "Copy CSS" for standard stylesheets.',
];

const features = [
    'Live interactive preview box with instant updates as you tweak colors or direction.',
    'Optional middle "via" color stop for rich 3-color gradients.',
    'Opacity control that outputs both Tailwind v3/v4 slash syntax and RGBA CSS.',
    'One-click "Randomize" button for instant color inspiration.',
    '100% browser-based with zero dependencies or server calls.',
];
</script>

<template>
    <AppLayout>
        <SeoHead
            :title="seo.title"
            :description="seo.meta_description"
            :canonical="seo.canonical_url"
            :faq-schema="seo.faqs"
        />

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="mb-6">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-pink-600 dark:text-pink-400 mb-2">
                    <Palette class="w-4 h-4" />
                    <span>Design & CSS</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">
                    Tailwind CSS Gradient Generator
                </h1>
                <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-300">
                    Craft custom Tailwind gradients visually and copy the Tailwind classes or raw CSS.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <div class="lg:col-span-3 space-y-6">
                    <!-- Live Preview -->
                    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-xs">
                        <div
                            class="w-full h-56 sm:h-64 rounded-xl shadow-inner flex items-center justify-center transition-all duration-200"
                            :style="{ backgroundImage: cssGradient }"
                        >
                            <span class="px-4 py-2 rounded-xl bg-white/85 dark:bg-slate-950/75 backdrop-blur-xs text-xs font-semibold text-slate-800 dark:text-slate-100 shadow-sm">
                                Live Gradient Preview
                            </span>
                        </div>
                    </div>

                    <!-- Controls -->
                    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-xs space-y-6">
                        <div class="flex items-center justify-between">
                            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Gradient Controls</h2>
                            <button
                                type="button"
                                @click="randomize"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
                            >
                                <RefreshCw class="w-3.5 h-3.5" />
                                <span>Randomize</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1.5">Direction</label>
                                <select
                                    v-model="selectedDirection"
                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                >
                                    <option v-for="dir in directions" :key="dir.tw" :value="dir">
                                        {{ dir.label }} ({{ dir.tw.replace('bg-gradient-', '') }})
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1.5">From Color</label>
                                <div class="flex items-center gap-2">
                                    <input v-model="fromColor" type="color" class="w-10 h-9 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer bg-transparent" />
                                    <input v-model="fromColor" type="text" class="w-full px-2.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 font-mono text-xs" />
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Via Color</label>
                                    <label class="inline-flex items-center gap-1 text-xs text-slate-500 cursor-pointer">
                                        <input v-model="useVia" type="checkbox" class="rounded text-indigo-600" />
                                        <span>Enable</span>
                                    </label>
                                </div>
                                <div class="flex items-center gap-2" :class="{ 'opacity-40 pointer-events-none': !useVia }">
                                    <input v-model="viaColor" type="color" class="w-10 h-9 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer bg-transparent" />
                                    <input v-model="viaColor" type="text" class="w-full px-2.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 font-mono text-xs" />
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1.5">To Color</label>
                                <div class="flex items-center gap-2">
                                    <input v-model="toColor" type="color" class="w-10 h-9 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer bg-transparent" />
                                    <input v-model="toColor" type="text" class="w-full px-2.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 font-mono text-xs" />
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-xs font-medium text-slate-600 dark:text-slate-400 mb-1.5">
                                <span>Opacity</span>
                                <span>{{ opacity }}%</span>
                            </div>
                            <input v-model.number="opacity" type="range" min="10" max="100" step="5" class="w-full accent-indigo-600 cursor-pointer" />
                        </div>
                    </div>

                    <!-- Output Code -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-xs">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Tailwind CSS Classes</span>
                                <button
                                    type="button"
                                    @click="copyToClipboard(tailwindClasses, 'Copied Tailwind classes!')"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium cursor-pointer"
                                >
                                    <Copy class="w-3 h-3" />
                                    <span>Copy Tailwind</span>
                                </button>
                            </div>
                            <pre class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 font-mono text-xs text-slate-800 dark:text-slate-200 overflow-x-auto">{{ tailwindClasses }}</pre>
                        </div>

                        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-xs">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Standard CSS</span>
                                <button
                                    type="button"
                                    @click="copyToClipboard(cssCode, 'Copied CSS code!')"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium cursor-pointer"
                                >
                                    <Copy class="w-3 h-3" />
                                    <span>Copy CSS</span>
                                </button>
                            </div>
                            <pre class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 font-mono text-xs text-slate-800 dark:text-slate-200 overflow-x-auto">{{ cssCode }}</pre>
                        </div>
                    </div>

                    <AdSlot variant="horizontal" />
                </div>

                <aside class="space-y-6">
                    <AdSlot variant="sidebar" />
                </aside>
            </div>

            <ToolSeoSection
                :intro="seoIntro"
                :how-to-use="howToUse"
                :features="features"
                :faqs="seo.faqs"
            />
        </div>
    </AppLayout>
</template>
