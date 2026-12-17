import { ref } from 'vue';

const toasts = ref([]);
let nextId = 1;

export function useToast() {
    function showToast(message = 'Copied!', duration = 2200) {
        const id = nextId++;
        toasts.value.push({ id, message });
        setTimeout(() => {
            toasts.value = toasts.value.filter((t) => t.id !== id);
        }, duration);
    }

    async function copyToClipboard(text, message = 'Copied to clipboard!') {
        if (!text) return false;
        try {
            await navigator.clipboard.writeText(text);
            showToast(message);
            return true;
        } catch {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            showToast(message);
            return true;
        }
    }

    return {
        toasts,
        showToast,
        copyToClipboard,
    };
}
