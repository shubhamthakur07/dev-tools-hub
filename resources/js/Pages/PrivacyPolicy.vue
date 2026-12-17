<script setup>
import AppLayout from '../Layouts/AppLayout.vue';
import SeoHead from '../Components/SeoHead.vue';

defineProps({ seo: Object });
</script>

<template>
    <AppLayout>
        <SeoHead :title="seo.title" :description="seo.meta_description" :canonical="seo.canonical_url" />

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-6">Privacy Policy</h1>
            <div class="space-y-5 text-slate-600 dark:text-slate-300 leading-relaxed text-sm sm:text-base">
                <p>
                    At DevKitHub, your privacy is our top priority. This Privacy Policy outlines how we handle information when you visit our website.
                </p>
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white pt-2">1. Client-Side Data Processing</h2>
                <p>
                    All developer and designer tools on DevKitHub execute entirely within your browser using JavaScript. We do not transmit, store, or log any JSON, SQL, CSS, or cron data you enter into our tools.
                </p>
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white pt-2">2. Cookies & Local Storage</h2>
                <p>
                    We use browser <code class="px-1 py-0.5 rounded bg-slate-100 dark:bg-slate-800">localStorage</code> solely to remember your Light/Dark mode preference.
                </p>
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white pt-2">3. Google AdSense & Third-Party Advertising</h2>
                <p>
                    We may use Google AdSense to display non-intrusive advertisements. Google, as a third-party vendor, uses cookies to serve ads based on a user's prior visits to this website or other websites. You may opt out of personalized advertising by visiting Google's Ads Settings.
                </p>
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white pt-2">4. Contact</h2>
                <p>
                    If you have any questions about this Privacy Policy, please reach out via our Contact page.
                </p>
            </div>
        </div>
    </AppLayout>
</template>
