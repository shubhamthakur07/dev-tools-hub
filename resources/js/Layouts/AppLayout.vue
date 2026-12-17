<script setup>
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Sun, Moon, Terminal, Menu, X, CheckCircle2 } from 'lucide-vue-next';
import { useToast } from '../composables/useToast';

const { toasts } = useToast();
const isDark = ref(false);
const mobileMenuOpen = ref(false);

onMounted(() => {
    const saved = localStorage.getItem('theme');
    if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        isDark.value = true;
        document.documentElement.classList.add('dark');
    } else {
        isDark.value = false;
        document.documentElement.classList.remove('dark');
    }
});

function toggleTheme() {
    isDark.value = !isDark.value;
    if (isDark.value) {
        document.documentElement.classList.add('dark');
        localStorage.setItem('theme', 'dark');
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('theme', 'light');
    }
}
</script>

<template>
    <div class="min-h-screen flex flex-col bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
        <!-- Top Navbar -->
        <header class="sticky top-0 z-40 border-b border-slate-200 dark:border-slate-800 bg-white/85 dark:bg-slate-900/85 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <Link href="/" class="flex items-center gap-2.5 font-bold text-lg tracking-tight text-slate-900 dark:text-white">
                    <span class="p-1.5 rounded-lg bg-indigo-600 text-white shadow-xs">
                        <Terminal class="w-5 h-5" />
                    </span>
                    <span>DevKit<span class="text-indigo-600 dark:text-indigo-400">Hub</span></span>
                </Link>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600 dark:text-slate-300">
                    <Link href="/" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">All Tools</Link>
                    <Link href="/tools/json-to-csv" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">JSON to CSV</Link>
                    <Link href="/tools/tailwind-gradient-generator" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Tailwind Gradients</Link>
                    <Link href="/tools/cron-expression-generator" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Cron Generator</Link>
                    <Link href="/tools/sql-formatter" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">SQL Formatter</Link>
                </nav>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="toggleTheme"
                        aria-label="Toggle dark mode"
                        class="p-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                    >
                        <Sun v-if="isDark" class="w-4 h-4 text-amber-400" />
                        <Moon v-else class="w-4 h-4 text-slate-700" />
                    </button>

                    <button
                        type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        aria-label="Toggle menu"
                        class="md:hidden p-2 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 cursor-pointer"
                    >
                        <X v-if="mobileMenuOpen" class="w-5 h-5" />
                        <Menu v-else class="w-5 h-5" />
                    </button>
                </div>
            </div>

            <!-- Mobile Nav -->
            <div v-show="mobileMenuOpen" class="md:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-3 space-y-2 text-sm">
                <Link href="/" @click="mobileMenuOpen = false" class="block py-1.5 font-medium text-slate-700 dark:text-slate-200">All Tools</Link>
                <Link href="/tools/json-to-csv" @click="mobileMenuOpen = false" class="block py-1.5 text-slate-600 dark:text-slate-300">JSON to CSV</Link>
                <Link href="/tools/tailwind-gradient-generator" @click="mobileMenuOpen = false" class="block py-1.5 text-slate-600 dark:text-slate-300">Tailwind Gradients</Link>
                <Link href="/tools/cron-expression-generator" @click="mobileMenuOpen = false" class="block py-1.5 text-slate-600 dark:text-slate-300">Cron Generator</Link>
                <Link href="/tools/sql-formatter" @click="mobileMenuOpen = false" class="block py-1.5 text-slate-600 dark:text-slate-300">SQL Formatter</Link>
                <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex gap-4 text-xs text-slate-500">
                    <Link href="/about" @click="mobileMenuOpen = false">About</Link>
                    <Link href="/privacy-policy" @click="mobileMenuOpen = false">Privacy</Link>
                    <Link href="/contact" @click="mobileMenuOpen = false">Contact</Link>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 mt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500 dark:text-slate-400">
                <div class="flex items-center gap-2">
                    <Terminal class="w-4 h-4 text-indigo-600 dark:text-indigo-400" />
                    <span>&copy; {{ new Date().getFullYear() }} DevKitHub. 100% Client-Side Privacy-First Tools.</span>
                </div>
                <div class="flex items-center gap-6">
                    <Link href="/about" class="hover:text-slate-900 dark:hover:text-white transition-colors">About</Link>
                    <Link href="/privacy-policy" class="hover:text-slate-900 dark:hover:text-white transition-colors">Privacy Policy</Link>
                    <Link href="/contact" class="hover:text-slate-900 dark:hover:text-white transition-colors">Contact</Link>
                    <a href="/sitemap.xml" class="hover:text-slate-900 dark:hover:text-white transition-colors">Sitemap</a>
                </div>
            </div>
        </footer>

        <!-- Toast Notifications -->
        <div class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none">
            <TransitionGroup
                enter-active-class="transition ease-out duration-200"
                enter-from-class="opacity-0 translate-y-2"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition ease-in duration-150"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 translate-y-2"
            >
                <div
                    v-for="toast in toasts"
                    :key="toast.id"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-900 text-sm font-medium shadow-lg"
                >
                    <CheckCircle2 class="w-4 h-4 text-emerald-400 dark:text-emerald-600 shrink-0" />
                    <span>{{ toast.message }}</span>
                </div>
            </TransitionGroup>
        </div>
    </div>
</template>
