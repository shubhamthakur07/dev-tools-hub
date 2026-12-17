<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Search, FileJson, Palette, Clock, Database, ArrowRight, ShieldCheck, Zap, Cpu } from 'lucide-vue-next';
import AppLayout from '../Layouts/AppLayout.vue';
import SeoHead from '../Components/SeoHead.vue';
import AdSlot from '../Components/AdSlot.vue';

const props = defineProps({
    seo: Object,
});

const searchQuery = ref('');

const tools = [
    {
        slug: 'json-to-csv',
        name: 'JSON to CSV / Excel Formatter',
        description: 'Validate, pretty-print, minify JSON, and convert JSON arrays into clean CSV files for Excel.',
        category: 'Data & Formats',
        href: '/tools/json-to-csv',
        icon: FileJson,
        color: 'text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-950/60',
    },
    {
        slug: 'tailwind-gradient-generator',
        name: 'Tailwind CSS Gradient Generator',
        description: 'Visually craft multi-stop Tailwind gradients with live preview, opacity, and one-click CSS/class copy.',
        category: 'Design & CSS',
        href: '/tools/tailwind-gradient-generator',
        icon: Palette,
        color: 'text-pink-600 dark:text-pink-400 bg-pink-50 dark:bg-pink-950/60',
    },
    {
        slug: 'cron-expression-generator',
        name: 'Cron Expression Generator & Explainer',
        description: 'Build cron schedules visually with presets and get instant plain-English explanations.',
        category: 'DevOps & Scheduling',
        href: '/tools/cron-expression-generator',
        icon: Clock,
        color: 'text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/60',
    },
    {
        slug: 'sql-formatter',
        name: 'SQL Query Formatter',
        description: 'Beautify messy SQL queries with customizable indentation and automatic keyword uppercasing.',
        category: 'Database',
        href: '/tools/sql-formatter',
        icon: Database,
        color: 'text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/60',
    },
];

const filteredTools = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    if (!q) return tools;
    return tools.filter(
        (t) =>
            t.name.toLowerCase().includes(q) ||
            t.description.toLowerCase().includes(q) ||
            t.category.toLowerCase().includes(q)
    );
});
</script>

<template>
    <AppLayout>
        <SeoHead
            :title="seo.title"
            :description="seo.meta_description"
            :canonical="seo.canonical_url"
        />

        <!-- Hero Section -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8 text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 dark:bg-indigo-950/70 text-indigo-700 dark:text-indigo-300 text-xs font-semibold mb-5 border border-indigo-200/70 dark:border-indigo-800/70">
                <ShieldCheck class="w-3.5 h-3.5" />
                <span>100% Client-Side &bull; Zero Server Uploads</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-slate-900 dark:text-white max-w-3xl mx-auto">
                Fast, Privacy-First Tools for <span class="text-indigo-600 dark:text-indigo-400">Developers & Designers</span>
            </h1>
            <p class="mt-4 text-base sm:text-lg text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">
                Format JSON, generate Tailwind gradients, build Cron schedules, and beautify SQL queries—all running instantaneously in your browser.
            </p>

            <!-- Search Bar -->
            <div class="mt-8 max-w-xl mx-auto relative">
                <Search class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Search tools (e.g., JSON, Tailwind, Cron, SQL)..."
                    class="w-full pl-11 pr-4 py-3.5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder-slate-400 shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
            </div>
        </section>

        <!-- Tool Grid -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div v-if="filteredTools.length === 0" class="text-center py-12 text-slate-500 dark:text-slate-400">
                No tools matched "{{ searchQuery }}". Try another keyword.
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <Link
                    v-for="tool in filteredTools"
                    :key="tool.slug"
                    :href="tool.href"
                    class="group rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 shadow-xs hover:shadow-md hover:border-indigo-300 dark:hover:border-indigo-700 transition-all flex flex-col justify-between"
                >
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div :class="['p-3 rounded-xl', tool.color]">
                                <component :is="tool.icon" class="w-6 h-6" />
                            </div>
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                {{ tool.category }}
                            </span>
                        </div>
                        <h2 class="text-xl font-semibold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                            {{ tool.name }}
                        </h2>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            {{ tool.description }}
                        </p>
                    </div>
                    <div class="mt-6 flex items-center text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                        <span>Open Tool</span>
                        <ArrowRight class="w-4 h-4 ml-1.5 group-hover:translate-x-1 transition-transform" />
                    </div>
                </Link>
            </div>
        </section>

        <!-- Ad Slot -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <AdSlot variant="horizontal" />
        </section>

        <!-- Value Props -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6">
                    <Zap class="w-6 h-6 text-indigo-600 dark:text-indigo-400 mb-3" />
                    <h3 class="font-semibold text-slate-900 dark:text-white">Instant Execution</h3>
                    <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-300">No network round-trips. Every transformation happens in milliseconds right inside your browser.</p>
                </div>
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6">
                    <ShieldCheck class="w-6 h-6 text-emerald-600 dark:text-emerald-400 mb-3" />
                    <h3 class="font-semibold text-slate-900 dark:text-white">Complete Data Privacy</h3>
                    <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-300">Your JSON payloads, SQL queries, and configs never leave your device or touch our servers.</p>
                </div>
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6">
                    <Cpu class="w-6 h-6 text-amber-600 dark:text-amber-400 mb-3" />
                    <h3 class="font-semibold text-slate-900 dark:text-white">Zero Sign-Up Required</h3>
                    <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-300">Bookmark any tool URL and use it immediately without accounts, paywalls, or rate limits.</p>
                </div>
            </div>
        </section>
    </AppLayout>
</template>
