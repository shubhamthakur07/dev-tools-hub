<script setup>
import { ref, computed } from 'vue';
import { Copy, Clock } from 'lucide-vue-next';
import AppLayout from '../../Layouts/AppLayout.vue';
import SeoHead from '../../Components/SeoHead.vue';
import AdSlot from '../../Components/AdSlot.vue';
import ToolSeoSection from '../../Components/ToolSeoSection.vue';
import { useToast } from '../../composables/useToast';

const props = defineProps({
    seo: Object,
});

const { copyToClipboard } = useToast();

const minute = ref('*/5');
const hour = ref('*');
const day = ref('*');
const month = ref('*');
const weekday = ref('*');

const presets = [
    { label: 'Every minute', expr: ['*', '*', '*', '*', '*'] },
    { label: 'Every 5 minutes', expr: ['*/5', '*', '*', '*', '*'] },
    { label: 'Every hour', expr: ['0', '*', '*', '*', '*'] },
    { label: 'Every day at midnight', expr: ['0', '0', '*', '*', '*'] },
    { label: 'Every Monday at 9 AM', expr: ['0', '9', '*', '*', '1'] },
    { label: '1st of every month', expr: ['0', '0', '1', '*', '*'] },
];

function applyPreset(expr) {
    [minute.value, hour.value, day.value, month.value, weekday.value] = expr;
}

const cronExpression = computed(() => {
    return `${minute.value || '*'} ${hour.value || '*'} ${day.value || '*'} ${month.value || '*'} ${weekday.value || '*'}`;
});

const monthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
const weekdayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

function describeField(val, unit, names = null) {
    if (val === '*') return `every ${unit}`;
    if (val.startsWith('*/')) {
        const step = val.slice(2);
        return `every ${step} ${unit}${step === '1' ? '' : 's'}`;
    }
    if (names && /^\d+$/.test(val)) {
        const idx = parseInt(val, 10);
        if (names[idx]) return names[idx];
    }
    return `at ${unit} ${val}`;
}

const humanExplanation = computed(() => {
    const m = minute.value || '*';
    const h = hour.value || '*';
    const d = day.value || '*';
    const mo = month.value || '*';
    const w = weekday.value || '*';

    if (m === '*' && h === '*' && d === '*' && mo === '*' && w === '*') {
        return 'Runs every minute, every hour, every day.';
    }

    const parts = [];
    if (m.startsWith('*/')) {
        parts.push(`Runs every ${m.slice(2)} minutes`);
    } else if (m === '*') {
        parts.push('Runs every minute');
    } else {
        parts.push(`Runs at minute ${m}`);
    }

    if (h !== '*') {
        parts.push(h.startsWith('*/') ? `every ${h.slice(2)} hours` : `past hour ${h}`);
    }
    if (d !== '*') {
        parts.push(`on day ${d} of the month`);
    }
    if (mo !== '*') {
        parts.push(`in ${describeField(mo, 'month', monthNames)}`);
    }
    if (w !== '*') {
        parts.push(`on ${describeField(w, 'weekday', weekdayNames)}`);
    }

    return parts.join(', ') + '.';
});

const seoIntro =
    'Cron jobs power scheduled tasks across Linux servers, Laravel task scheduling, GitHub Actions, and cloud workers. Our Cron Expression Generator & Explainer helps you build accurate 5-field cron expressions visually and translates them into plain English so you never deploy a misconfigured schedule.';

const howToUse = [
    'Click a common preset button (like "Every 5 minutes" or "Every day at midnight") to start quickly, or customize each field.',
    'Use the Minute, Hour, Day, Month, and Weekday selectors to fine-tune your schedule.',
    'Review the live plain-English explanation to verify when your job will run.',
    'Click "Copy Expression" to copy the 5-part cron string to your clipboard.',
];

const features = [
    'Visual dropdowns and custom input support for all 5 standard cron fields.',
    'Instant plain-English human-readable explanation of any cron expression.',
    'One-click presets for the most common developer & DevOps schedules.',
    '100% client-side execution with zero server round-trips.',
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
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 mb-2">
                    <Clock class="w-4 h-4" />
                    <span>DevOps & Scheduling</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">
                    Cron Expression Generator & Explainer
                </h1>
                <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-300">
                    Build cron schedules visually and get instant plain-English explanations.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <div class="lg:col-span-3 space-y-6">
                    <!-- Output Banner -->
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 shadow-xs text-center space-y-3">
                        <div class="flex flex-wrap items-center justify-center gap-3">
                            <code class="px-5 py-3 rounded-xl bg-slate-100 dark:bg-slate-950 font-mono text-2xl sm:text-3xl font-bold tracking-widest text-indigo-600 dark:text-indigo-400">
                                {{ cronExpression }}
                            </code>
                            <button
                                type="button"
                                @click="copyToClipboard(cronExpression, 'Copied cron expression!')"
                                class="inline-flex items-center gap-1.5 px-4 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer"
                            >
                                <Copy class="w-4 h-4" />
                                <span>Copy</span>
                            </button>
                        </div>
                        <p class="text-sm sm:text-base font-medium text-slate-700 dark:text-slate-200">
                            {{ humanExplanation }}
                        </p>
                    </div>

                    <!-- Presets -->
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 shadow-xs">
                        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">Quick Presets</h2>
                        <div class="flex flex-wrap gap-2">
                            <button
                                v-for="preset in presets"
                                :key="preset.label"
                                type="button"
                                @click="applyPreset(preset.expr)"
                                class="px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-medium text-slate-700 dark:text-slate-200 hover:border-indigo-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors cursor-pointer"
                            >
                                {{ preset.label }}
                            </button>
                        </div>
                    </div>

                    <!-- Field Controls -->
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 shadow-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Minute (0-59)</label>
                                <input v-model="minute" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 font-mono text-sm" />
                                <select v-model="minute" class="mt-2 w-full px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs">
                                    <option value="*">Every minute (*)</option>
                                    <option value="*/5">Every 5 mins (*/5)</option>
                                    <option value="*/15">Every 15 mins (*/15)</option>
                                    <option value="0">At :00 (0)</option>
                                    <option value="30">At :30 (30)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Hour (0-23)</label>
                                <input v-model="hour" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 font-mono text-sm" />
                                <select v-model="hour" class="mt-2 w-full px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs">
                                    <option value="*">Every hour (*)</option>
                                    <option value="*/2">Every 2 hours (*/2)</option>
                                    <option value="0">Midnight (0)</option>
                                    <option value="9">9 AM (9)</option>
                                    <option value="12">Noon (12)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Day (1-31)</label>
                                <input v-model="day" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 font-mono text-sm" />
                                <select v-model="day" class="mt-2 w-full px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs">
                                    <option value="*">Every day (*)</option>
                                    <option value="1">1st of month (1)</option>
                                    <option value="15">15th of month (15)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Month (1-12)</label>
                                <input v-model="month" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 font-mono text-sm" />
                                <select v-model="month" class="mt-2 w-full px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs">
                                    <option value="*">Every month (*)</option>
                                    <option value="1">January (1)</option>
                                    <option value="6">June (6)</option>
                                    <option value="12">December (12)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Weekday (0-6)</label>
                                <input v-model="weekday" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 font-mono text-sm" />
                                <select v-model="weekday" class="mt-2 w-full px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs">
                                    <option value="*">Every day (*)</option>
                                    <option value="1-5">Mon-Fri (1-5)</option>
                                    <option value="1">Monday (1)</option>
                                    <option value="0">Sunday (0)</option>
                                </select>
                            </div>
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
