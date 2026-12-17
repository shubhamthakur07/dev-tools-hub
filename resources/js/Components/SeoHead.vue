<script setup>
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    title: {
        type: String,
        required: true,
    },
    description: {
        type: String,
        default: 'Free, fast, 100% client-side developer and designer utility tools.',
    },
    canonical: {
        type: String,
        default: '',
    },
    faqSchema: {
        type: Array,
        default: () => [],
    },
});

const jsonLd = computed(() => {
    if (!props.faqSchema || props.faqSchema.length === 0) return null;
    return JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'FAQPage',
        mainEntity: props.faqSchema.map((item) => ({
            '@type': 'Question',
            name: item.question,
            acceptedAnswer: {
                '@type': 'Answer',
                text: item.answer,
            },
        })),
    });
});
</script>

<template>
    <Head>
        <title>{{ title }}</title>
        <meta name="description" :content="description" />
        <meta property="og:title" :content="title" />
        <meta property="og:description" :content="description" />
        <meta property="og:type" content="website" />
        <link v-if="canonical" rel="canonical" :href="canonical" />
        <component :is="'script'" v-if="jsonLd" type="application/ld+json" v-html="jsonLd" />
    </Head>
</template>
