<script setup>
import { computed } from 'vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    modelValue: { type: Boolean, default: false },
    title: { type: String, default: '' },
    description: { type: String, default: '' },
    maxWidth: { type: String, default: 'md' },
    closeable: { type: Boolean, default: true },
});

const emit = defineEmits(['update:modelValue']);

const widths = {
    sm: 'max-w-sm',
    md: 'max-w-lg',
    lg: 'max-w-2xl',
    xl: 'max-w-4xl',
};

const width = computed(() => widths[props.maxWidth] || widths.md);

function close() {
    if (props.closeable) emit('update:modelValue', false);
}
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-150 ease-out"
            enter-from-class="opacity-0"
            leave-active-class="transition duration-100 ease-in"
            leave-to-class="opacity-0"
        >
            <div v-if="modelValue" class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center">
                <div class="absolute inset-0 bg-ink/35 backdrop-blur-[2px]" @click="close" />
                <div
                    class="relative max-h-[calc(100dvh_-_2rem)] w-full overflow-y-auto rounded-2xl border border-line bg-ivory p-6 paper-shadow"
                    :class="width"
                    role="dialog"
                    aria-modal="true"
                >
                    <div class="mb-4 flex items-start justify-between gap-4">
                        <div>
                            <h2 v-if="title" class="text-xl text-ink">{{ title }}</h2>
                            <p v-if="description" class="mt-1 text-sm text-muted">{{ description }}</p>
                        </div>
                        <button
                            v-if="closeable"
                            type="button"
                            class="rounded-lg p-1.5 text-muted transition hover:bg-cream hover:text-ink"
                            aria-label="Tutup"
                            @click="close"
                        >
                            <Icon name="x" :size="18" />
                        </button>
                    </div>
                    <slot />
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
