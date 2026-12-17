<script setup>
import { ref } from 'vue';
import { ChevronDown, BookOpen, Sparkles, HelpCircle } from 'lucide-vue-next';

defineProps({
    howToUse: {
        type: Array,
        required: true,
    },
    features: {
        type: Array,
        required: true,
    },
    faqs: {
        type: Array,
        required: true,
    },
    intro: {
        type: String,
        default: '',
    },
});

const openIndex = ref(0);

function toggleFaq(index) {
    openIndex.value = openIndex.value === index ? -1 : index;
}
</script>

<template>
    <section class="mt-10 space-y-8 border-t border-slate-200 dark:border-slate-800 pt-10">
        <div v-if="intro" class="prose prose-slate dark:prose-invert max-w-none">
            <p class="text-slate-600 dark:text-slate-300 leading-relaxed text-base">
                {{ intro }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- How to Use -->
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 shadow-xs">
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="p-2 rounded-lg bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400">
                        <BookOpen class="w-5 h-5" />
                    </div>
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">How to Use</h2>
                </div>
                <ol class="space-y-3 text-sm text-slate-600 dark:text-slate-300 list-decimal list-inside">
                    <li v-for="(step, idx) in howToUse" :key="idx" class="leading-relaxed">
                        {{ step }}
                    </li>
                </ol>
            </div>

            <!-- Key Features -->
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 shadow-xs">
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="p-2 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
                        <Sparkles class="w-5 h-5" />
                    </div>
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Key Features</h2>
                </div>
                <ul class="space-y-3 text-sm text-slate-600 dark:text-slate-300">
                    <li v-for="(feature, idx) in features" :key="idx" class="flex items-start gap-2 leading-relaxed">
                        <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <span>{{ feature }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- FAQ Accordion -->
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 shadow-xs">
            <div class="flex items-center gap-2.5 mb-5">
                <div class="p-2 rounded-lg bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400">
                    <HelpCircle class="w-5 h-5" />
                </div>
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Frequently Asked Questions</h2>
            </div>

            <div class="divide-y divide-slate-200 dark:divide-slate-800">
                <div v-for="(faq, idx) in faqs" :key="idx" class="py-3.5 first:pt-0 last:pb-0">
                    <button
                        type="button"
                        @click="toggleFaq(idx)"
                        class="w-full flex items-center justify-between text-left gap-4 py-1 font-medium text-slate-900 dark:text-slate-100 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors cursor-pointer"
                    >
                        <span>{{ faq.question }}</span>
                        <ChevronDown
                            :class="[
                                'w-4 h-4 shrink-0 text-slate-400 transition-transform duration-200',
                                openIndex === idx ? 'rotate-180' : '',
                            ]"
                        />
                    </button>
                    <div
                        v-show="openIndex === idx"
                        class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed pr-6"
                    >
                        {{ faq.answer }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
