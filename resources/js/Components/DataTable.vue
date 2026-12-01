<script setup>
defineProps({
    columns: { type: Array, default: () => [] },
    empty: { type: Boolean, default: false },
    emptyText: { type: String, default: 'Belum ada data.' },
});
</script>

<template>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-line">
                    <th
                        v-for="column in columns"
                        :key="column.key || column.label"
                        class="px-4 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase"
                        :class="column.class"
                    >
                        {{ column.label }}
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line/80">
                <tr v-if="empty">
                    <td :colspan="columns.length" class="px-4 py-10 text-center text-sm text-muted">
                        {{ emptyText }}
                    </td>
                </tr>
                <slot v-else />
            </tbody>
        </table>
    </div>
</template>
