<script setup>
import { ref, computed } from 'vue';
import { Copy, Download, Upload, Trash2, CheckCircle2, AlertCircle, FileJson } from 'lucide-vue-next';
import AppLayout from '../../Layouts/AppLayout.vue';
import SeoHead from '../../Components/SeoHead.vue';
import AdSlot from '../../Components/AdSlot.vue';
import ToolSeoSection from '../../Components/ToolSeoSection.vue';
import { useToast } from '../../composables/useToast';

const props = defineProps({
    seo: Object,
});

const { copyToClipboard, showToast } = useToast();

const sampleJson = JSON.stringify(
    [
        { id: 1, name: 'Alice Johnson', role: 'Frontend Engineer', active: true },
        { id: 2, name: 'Bob Smith', role: 'Product Designer', active: true },
        { id: 3, name: 'Charlie Lee', role: 'DevOps Specialist', active: false },
    ],
    null,
    2
);

const rawInput = ref(sampleJson);
const mode = ref('csv'); // 'pretty' | 'minify' | 'csv'

const parsedResult = computed(() => {
    const text = rawInput.value.trim();
    if (!text) {
        return { valid: true, data: null, error: '' };
    }
    try {
        const data = JSON.parse(text);
        return { valid: true, data, error: '' };
    } catch (e) {
        return { valid: false, data: null, error: e.message };
    }
});

function flattenObject(obj, prefix = '') {
    const result = {};
    for (const key in obj) {
        if (!Object.prototype.hasOwnProperty.call(obj, key)) continue;
        const propName = prefix ? `${prefix}.${key}` : key;
        const value = obj[key];
        if (value !== null && typeof value === 'object' && !Array.isArray(value)) {
            Object.assign(result, flattenObject(value, propName));
        } else if (Array.isArray(value)) {
            result[propName] = JSON.stringify(value);
        } else {
            result[propName] = value;
        }
    }
    return result;
}

function escapeCsvCell(val) {
    if (val === null || val === undefined) return '';
    const str = String(val);
    if (/[",\n\r]/.test(str)) {
        return `"${str.replace(/"/g, '""')}"`;
    }
    return str;
}

const outputText = computed(() => {
    if (!parsedResult.value.valid || parsedResult.value.data === null) return '';
    const data = parsedResult.value.data;

    if (mode.value === 'pretty') {
        return JSON.stringify(data, null, 2);
    }
    if (mode.value === 'minify') {
        return JSON.stringify(data);
    }

    // CSV conversion
    const rows = Array.isArray(data) ? data : [data];
    if (rows.length === 0) return '';

    const flatRows = rows.map((row) =>
        typeof row === 'object' && row !== null ? flattenObject(row) : { value: row }
    );

    const headers = Array.from(
        flatRows.reduce((set, row) => {
            Object.keys(row).forEach((k) => set.add(k));
            return set;
        }, new Set())
    );

    const headerLine = headers.map(escapeCsvCell).join(',');
    const bodyLines = flatRows.map((row) =>
        headers.map((h) => escapeCsvCell(row[h])).join(',')
    );

    return [headerLine, ...bodyLines].join('\n');
});

function handleFileUpload(event) {
    const file = event.target.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (e) => {
        rawInput.value = String(e.target?.result || '');
        showToast(`Loaded ${file.name}`);
    };
    reader.readAsText(file);
    event.target.value = '';
}

function downloadOutput() {
    if (!outputText.value) return;
    const isCsv = mode.value === 'csv';
    const blob = new Blob([outputText.value], {
        type: isCsv ? 'text/csv;charset=utf-8;' : 'application/json;charset=utf-8;',
    });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = isCsv ? 'converted-data.csv' : 'formatted.json';
    link.click();
    URL.revokeObjectURL(url);
    showToast(isCsv ? 'Downloaded CSV!' : 'Downloaded JSON!');
}

const seoIntro =
    'Working with API responses, configuration files, and database exports often requires switching between raw JSON and spreadsheet-friendly CSV formats. Our JSON to CSV & Excel Formatter runs 100% in your browser, giving you instant validation, pretty-printing, minification, and clean CSV conversion without ever uploading sensitive payloads to a server.';

const howToUse = [
    'Paste your raw JSON array or object into the left input editor, or click "Upload .json" to load a local file.',
    'Check the real-time validation badge to ensure your JSON syntax is valid; any syntax errors are highlighted immediately.',
    'Choose your desired output mode: "Convert to CSV", "Pretty Print", or "Minify".',
    'Click "Copy Output" to copy the result to your clipboard, or "Download" to save it as a .csv or .json file.',
];

const features = [
    '100% client-side processing — your data never leaves your browser.',
    'Automatic flattening of nested JSON objects into dot-notation CSV columns.',
    'RFC 4180 compliant CSV escaping for commas, quotes, and newlines.',
    'Instant switching between Pretty Print (2-space indent), Minify, and CSV.',
    'Direct .json file upload and one-click .csv download compatible with Excel and Google Sheets.',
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
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 mb-2">
                    <FileJson class="w-4 h-4" />
                    <span>Data & Formats</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">
                    JSON to CSV / Excel Formatter
                </h1>
                <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-300">
                    Validate, format, minify JSON, and convert JSON arrays to Excel-ready CSV files.
                </p>
            </div>

            <!-- Main Grid + Sidebar -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <div class="lg:col-span-3 space-y-4">
                    <!-- Toolbar -->
                    <div class="flex flex-wrap items-center justify-between gap-3 p-3 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                        <div class="flex items-center gap-1.5 bg-slate-100 dark:bg-slate-800 p-1 rounded-xl">
                            <button
                                type="button"
                                @click="mode = 'csv'"
                                :class="[
                                    'px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer',
                                    mode === 'csv'
                                        ? 'bg-white dark:bg-slate-900 text-indigo-600 dark:text-indigo-400 shadow-xs'
                                        : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white',
                                ]"
                            >
                                Convert to CSV
                            </button>
                            <button
                                type="button"
                                @click="mode = 'pretty'"
                                :class="[
                                    'px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer',
                                    mode === 'pretty'
                                        ? 'bg-white dark:bg-slate-900 text-indigo-600 dark:text-indigo-400 shadow-xs'
                                        : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white',
                                ]"
                            >
                                Pretty Print
                            </button>
                            <button
                                type="button"
                                @click="mode = 'minify'"
                                :class="[
                                    'px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer',
                                    mode === 'minify'
                                        ? 'bg-white dark:bg-slate-900 text-indigo-600 dark:text-indigo-400 shadow-xs'
                                        : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white',
                                ]"
                            >
                                Minify JSON
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer">
                                <Upload class="w-3.5 h-3.5" />
                                <span>Upload .json</span>
                                <input type="file" accept=".json,application/json" class="hidden" @change="handleFileUpload" />
                            </label>
                            <button
                                type="button"
                                @click="rawInput = ''"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
                            >
                                <Trash2 class="w-3.5 h-3.5" />
                                <span>Clear</span>
                            </button>
                        </div>
                    </div>

                    <!-- Validation Status -->
                    <div
                        v-if="rawInput.trim()"
                        :class="[
                            'flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-medium border',
                            parsedResult.valid
                                ? 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300'
                                : 'bg-rose-50 dark:bg-rose-950/40 border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300',
                        ]"
                    >
                        <CheckCircle2 v-if="parsedResult.valid" class="w-4 h-4 shrink-0" />
                        <AlertCircle v-else class="w-4 h-4 shrink-0" />
                        <span v-if="parsedResult.valid">Valid JSON</span>
                        <span v-else>Invalid JSON: {{ parsedResult.error }}</span>
                    </div>

                    <!-- Editors -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden shadow-xs">
                            <div class="px-4 py-2.5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50/70 dark:bg-slate-900">
                                <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Input JSON</span>
                            </div>
                            <textarea
                                v-model="rawInput"
                                rows="15"
                                spellcheck="false"
                                placeholder="Paste your JSON here..."
                                class="w-full p-4 font-mono text-xs sm:text-sm bg-transparent text-slate-800 dark:text-slate-100 focus:outline-none resize-y"
                            ></textarea>
                        </div>

                        <div class="flex flex-col rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden shadow-xs">
                            <div class="px-4 py-2.5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50/70 dark:bg-slate-900">
                                <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">
                                    {{ mode === 'csv' ? 'CSV Output' : 'Formatted JSON' }}
                                </span>
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        :disabled="!outputText"
                                        @click="copyToClipboard(outputText, 'Copied output!')"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-indigo-600 hover:bg-indigo-700 disabled:opacity-40 text-white text-xs font-medium cursor-pointer"
                                    >
                                        <Copy class="w-3 h-3" />
                                        <span>Copy</span>
                                    </button>
                                    <button
                                        type="button"
                                        :disabled="!outputText"
                                        @click="downloadOutput"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 disabled:opacity-40 text-xs font-medium text-slate-700 dark:text-slate-200 cursor-pointer"
                                    >
                                        <Download class="w-3 h-3" />
                                        <span>{{ mode === 'csv' ? '.csv' : '.json' }}</span>
                                    </button>
                                </div>
                            </div>
                            <textarea
                                :value="outputText"
                                readonly
                                rows="15"
                                spellcheck="false"
                                placeholder="Output will appear here..."
                                class="w-full p-4 font-mono text-xs sm:text-sm bg-slate-50/40 dark:bg-slate-950/40 text-slate-800 dark:text-slate-100 focus:outline-none resize-y"
                            ></textarea>
                        </div>
                    </div>

                    <!-- Horizontal Ad Slot below tool -->
                    <div class="pt-2">
                        <AdSlot variant="horizontal" />
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="space-y-6">
                    <AdSlot variant="sidebar" />
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 text-sm">
                        <h3 class="font-semibold text-slate-900 dark:text-white mb-2">Pro Tip</h3>
                        <p class="text-slate-600 dark:text-slate-300 text-xs leading-relaxed">
                            Nested JSON objects are automatically flattened using dot notation (e.g. <code class="px-1 py-0.5 rounded bg-slate-100 dark:bg-slate-800">user.email</code>) so every field maps cleanly to an Excel column.
                        </p>
                    </div>
                </aside>
            </div>

            <!-- SEO Content Section -->
            <ToolSeoSection
                :intro="seoIntro"
                :how-to-use="howToUse"
                :features="features"
                :faqs="seo.faqs"
            />
        </div>
    </AppLayout>
</template>
