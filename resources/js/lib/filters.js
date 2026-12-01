import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

export function useFilters(initial = {}) {
    const filters = ref({ ...initial });

    function apply(url) {
        const params = Object.fromEntries(
            Object.entries(filters.value).filter(([, value]) => value !== '' && value !== null && value !== undefined),
        );
        router.get(url, params, { preserveState: true, preserveScroll: true, replace: true });
    }

    function reset(url) {
        filters.value = { ...initial };
        router.get(url, {}, { preserveState: true, preserveScroll: true, replace: true });
    }

    return { filters, apply, reset };
}
