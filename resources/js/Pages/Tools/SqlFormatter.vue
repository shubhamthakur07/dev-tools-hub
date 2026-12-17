<script setup>
import { ref } from 'vue';
import { Copy, Trash2, Sparkles, Database } from 'lucide-vue-next';
import AppLayout from '../../Layouts/AppLayout.vue';
import SeoHead from '../../Components/SeoHead.vue';
import AdSlot from '../../Components/AdSlot.vue';
import ToolSeoSection from '../../Components/ToolSeoSection.vue';
import { useToast } from '../../composables/useToast';

const props = defineProps({
    seo: Object,
});

const { copyToClipboard, showToast } = useToast();

const rawSql = ref(
    'select u.id, u.name, u.email, count(o.id) as total_orders from users u left join orders o on o.user_id = u.id where u.active = 1 and o.created_at >= "2026-01-01" group by u.id, u.name, u.email order by total_orders desc limit 25;'
);
const formattedSql = ref('');
const indentSize = ref(2);
const uppercaseKeywords = ref(true);

const keywords = [
    'SELECT', 'FROM', 'WHERE', 'AND', 'OR', 'LEFT JOIN', 'RIGHT JOIN', 'INNER JOIN',
    'OUTER JOIN', 'JOIN', 'ON', 'GROUP BY', 'ORDER BY', 'HAVING', 'LIMIT', 'OFFSET',
    'INSERT INTO', 'VALUES', 'UPDATE', 'SET', 'DELETE FROM', 'CREATE TABLE', 'AS',
    'DESC', 'ASC', 'IN', 'NOT IN', 'IS NULL', 'IS NOT NULL', 'DISTINCT', 'UNION',
];

function formatSql() {
    let sql = rawSql.value.trim();
    if (!sql) {
        formattedSql.value = '';
        return;
    }

    // Normalize whitespace
    sql = sql.replace(/\s+/g, ' ');

    // Uppercase or preserve keywords
    const sortedKeywords = [...keywords].sort((a, b) => b.length - a.length);
    for (const kw of sortedKeywords) {
        const regex = new RegExp(`\\b${kw.replace(/\s+/g, '\\s+')}\\b`, 'gi');
        sql = sql.replace(regex, (match) => (uppercaseKeywords.value ? kw : match.toLowerCase()));
    }

    const indent = ' '.repeat(indentSize.value);
    const newlineBefore = [
        'SELECT', 'FROM', 'WHERE', 'LEFT JOIN', 'RIGHT JOIN', 'INNER JOIN',
        'OUTER JOIN', 'JOIN', 'GROUP BY', 'ORDER BY', 'HAVING', 'LIMIT', 'OFFSET',
        'INSERT INTO', 'VALUES', 'UPDATE', 'SET', 'DELETE FROM', 'UNION',
    ];

    for (const kw of newlineBefore) {
        const regex = new RegExp(`\\s+(${kw})\\b`, 'gi');
        sql = sql.replace(regex, (match, p1) => `\n${uppercaseKeywords.value ? kw : p1}`);
    }

    // Indent AND / OR
    sql = sql.replace(/\s+(AND|OR)\b/gi, (match, p1) => `\n${indent}${uppercaseKeywords.value ? p1.toUpperCase() : p1}`);

    // Break comma-separated columns in SELECT
    sql = sql.replace(/,\s*/g, `,\n${indent}`);

    formattedSql.value = sql.trim();
    showToast('SQL formatted!');
}

// Format initial sample
formatSql();

const seoIntro =
    'Long, single-line SQL queries from application logs or ORM debuggers are notoriously difficult to read and debug. Our SQL Query Formatter beautifies messy SQL statements in your browser with customizable indentation and automatic keyword uppercasing.';

const howToUse = [
    'Paste your raw or minified SQL query into the input editor.',
    'Choose your preferred indentation (2 spaces or 4 spaces) and toggle "Uppercase Keywords".',
    'Click "Format SQL" to beautify the query with clean line breaks and indentation.',
    'Click "Copy" to copy the formatted SQL to your clipboard.',
];

const features = [
    'Cleanly formats SELECT, JOIN, WHERE, GROUP BY, ORDER BY, and LIMIT clauses.',
    'Configurable 2-space or 4-space indentation.',
    'Optional automatic uppercasing of SQL keywords.',
    '100% client-side — your database schemas and queries stay private.',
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
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 mb-2">
                    <Database class="w-4 h-4" />
                    <span>Database</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">
                    SQL Query Formatter
                </h1>
                <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-300">
                    Beautify messy SQL queries with customizable indentation and keyword uppercasing.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <div class="lg:col-span-3 space-y-4">
                    <!-- Toolbar -->
                    <div class="flex flex-wrap items-center justify-between gap-3 p-3 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                        <div class="flex flex-wrap items-center gap-4">
                            <div class="flex items-center gap-2 text-xs">
                                <span class="font-medium text-slate-600 dark:text-slate-300">Indent:</span>
                                <select
                                    v-model.number="indentSize"
                                    class="px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs"
                                >
                                    <option :value="2">2 spaces</option>
                                    <option :value="4">4 spaces</option>
                                </select>
                            </div>

                            <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 dark:text-slate-200 cursor-pointer">
                                <input v-model="uppercaseKeywords" type="checkbox" class="rounded text-indigo-600" />
                                <span>Uppercase Keywords</span>
                            </label>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                @click="formatSql"
                                class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold cursor-pointer"
                            >
                                <Sparkles class="w-3.5 h-3.5" />
                                <span>Format SQL</span>
                            </button>
                            <button
                                type="button"
                                @click="rawSql = ''; formattedSql = ''"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
                            >
                                <Trash2 class="w-3.5 h-3.5" />
                                <span>Clear</span>
                            </button>
                        </div>
                    </div>

                    <!-- Editors -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden shadow-xs">
                            <div class="px-4 py-2.5 border-b border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900">
                                <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Raw SQL Input</span>
                            </div>
                            <textarea
                                v-model="rawSql"
                                rows="14"
                                spellcheck="false"
                                placeholder="Paste your SQL query here..."
                                class="w-full p-4 font-mono text-xs sm:text-sm bg-transparent text-slate-800 dark:text-slate-100 focus:outline-none resize-y"
                            ></textarea>
                        </div>

                        <div class="flex flex-col rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden shadow-xs">
                            <div class="px-4 py-2.5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50/70 dark:bg-slate-900">
                                <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Formatted SQL</span>
                                <button
                                    type="button"
                                    :disabled="!formattedSql"
                                    @click="copyToClipboard(formattedSql, 'Copied formatted SQL!')"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-indigo-600 hover:bg-indigo-700 disabled:opacity-40 text-white text-xs font-medium cursor-pointer"
                                >
                                    <Copy class="w-3 h-3" />
                                    <span>Copy</span>
                                </button>
                            </div>
                            <textarea
                                :value="formattedSql"
                                readonly
                                rows="14"
                                spellcheck="false"
                                placeholder="Formatted SQL will appear here..."
                                class="w-full p-4 font-mono text-xs sm:text-sm bg-slate-50/40 dark:bg-slate-950/40 text-slate-800 dark:text-slate-100 focus:outline-none resize-y"
                            ></textarea>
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
