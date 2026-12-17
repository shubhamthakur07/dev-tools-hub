<script setup>
import AppLayout from '../Layouts/AppLayout.vue';
import SeoHead from '../Components/SeoHead.vue';

defineProps({ seo: Object });
</script>

<template>
    <AppLayout>
        <SeoHead :title="seo.title" :description="seo.meta_description" :canonical="seo.canonical_url" />

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-6">About DevKitHub</h1>
            <div class="space-y-4 text-slate-600 dark:text-slate-300 leading-relaxed text-base">
                <p>
                    DevKitHub is a collection of fast, lightweight, and privacy-first micro-tools built specifically for software developers, UI/UX designers, and DevOps engineers.
                </p>
                <p>
                    Every utility on DevKitHub—from our JSON to CSV converter and SQL formatter to our Tailwind CSS gradient builder and Cron expression explainer—runs 100% client-side in your web browser. Your code, queries, and data never leave your device.
                </p>
                <p>
                    Our mission is to eliminate bloated, ad-heavy, or paywalled utility sites by offering clean, distraction-free tools that load instantaneously and respect your privacy.
                </p>
            </div>
        </div>
    </AppLayout>
</template>
