<script setup>
import Modal from '@/Components/Modal.vue';
import Btn from '@/Components/Btn.vue';

defineProps({
    modelValue: { type: Boolean, default: false },
    title: { type: String, default: 'Konfirmasi tindakan' },
    message: { type: String, default: 'Apakah Anda yakin ingin melanjutkan?' },
    confirmLabel: { type: String, default: 'Ya, lanjutkan' },
    cancelLabel: { type: String, default: 'Batal' },
    danger: { type: Boolean, default: false },
    processing: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue', 'confirm']);
</script>

<template>
    <Modal
        :model-value="modelValue"
        :title="title"
        :max-width="'sm'"
        :closeable="!processing"
        @update:model-value="emit('update:modelValue', $event)"
    >
        <p class="text-sm leading-relaxed text-muted">{{ message }}</p>
        <div class="mt-6 flex justify-end gap-2.5">
            <Btn variant="secondary" :disabled="processing" @click="emit('update:modelValue', false)">
                {{ cancelLabel }}
            </Btn>
            <Btn :variant="danger ? 'danger' : 'primary'" :disabled="processing" @click="emit('confirm')">
                {{ processing ? 'Memproses…' : confirmLabel }}
            </Btn>
        </div>
    </Modal>
</template>
