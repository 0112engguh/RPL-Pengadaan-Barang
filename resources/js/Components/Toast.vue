<script setup>
import { ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

const page = usePage();
const visible = ref(false);
const type = ref('success');
const message = ref('');
let timer = null;

watch(
    () => page.props.flash,
    (flash) => {
        const text = flash?.success || flash?.error;
        if (!text) return;
        type.value = flash?.success ? 'success' : 'error';
        message.value = text;
        visible.value = true;
        clearTimeout(timer);
        timer = setTimeout(() => (visible.value = false), 6000);
    },
    { immediate: true, deep: true },
);

function dismiss() {
    visible.value = false;
    clearTimeout(timer);
}
</script>

<template>
    <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="translate-y-2 opacity-0"
        leave-active-class="transition duration-150 ease-in"
        leave-to-class="translate-y-2 opacity-0"
    >
        <div v-if="visible" class="fixed right-4 bottom-4 z-[60] w-[calc(100%-2rem)] max-w-sm">
            <div
                class="flex items-start gap-3 rounded-xl border px-4 py-3.5 paper-shadow"
                :class="type === 'success' ? 'border-sage-ink/20 bg-sage text-sage-ink' : 'border-red-ink/20 bg-red-soft text-red-ink'"
                role="status"
            >
                <Icon :name="type === 'success' ? 'check-circle' : 'alert-triangle'" :size="18" class="mt-0.5 shrink-0" />
                <p class="flex-1 text-sm leading-snug">{{ message }}</p>
                <button type="button" class="rounded p-0.5 opacity-70 transition hover:opacity-100" aria-label="Tutup" @click="dismiss">
                    <Icon name="x" :size="15" />
                </button>
            </div>
        </div>
    </Transition>
</template>
