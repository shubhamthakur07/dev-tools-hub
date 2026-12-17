<script setup>
import { ref } from 'vue';
import AppLayout from '../Layouts/AppLayout.vue';
import SeoHead from '../Components/SeoHead.vue';
import { useToast } from '../composables/useToast';

defineProps({ seo: Object });

const { showToast } = useToast();
const name = ref('');
const email = ref('');
const message = ref('');
const submitted = ref(false);

function handleSubmit() {
    if (!name.value.trim() || !email.value.trim() || !message.value.trim()) return;
    submitted.value = true;
    showToast('Message received! Thank you.');
    name.value = '';
    email.value = '';
    message.value = '';
}
</script>

<template>
    <AppLayout>
        <SeoHead :title="seo.title" :description="seo.meta_description" :canonical="seo.canonical_url" />

        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-3">Contact Us</h1>
            <p class="text-slate-600 dark:text-slate-300 text-sm mb-8">
                Have a feature request, bug report, or new tool suggestion? Send us a message below or email us at
                <a href="mailto:hello@devkithub.example.com" class="text-indigo-600 dark:text-indigo-400 underline">hello@devkithub.example.com</a>.
            </p>

            <div v-if="submitted" class="mb-6 p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-sm">
                Thank you for reaching out! We'll get back to you as soon as possible.
            </div>

            <form @submit.prevent="handleSubmit" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 shadow-xs space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Name</label>
                    <input v-model="name" type="text" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Email</label>
                    <input v-model="email" type="email" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Message</label>
                    <textarea v-model="message" rows="5" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                    Send Message
                </button>
            </form>
        </div>
    </AppLayout>
</template>
