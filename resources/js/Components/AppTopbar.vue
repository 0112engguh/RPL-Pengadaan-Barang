<script setup>
import { computed, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

defineEmits(['toggle-sidebar']);

const page = usePage();
const user = computed(() => page.props.auth?.user);
const notifications = computed(() => page.props.notifications);
const openMenu = ref(null);

function toggleMenu(name) {
    openMenu.value = openMenu.value === name ? null : name;
}

function readNotification(item) {
    openMenu.value = null;
    router.post(`/notifications/${item.id}/read`, {}, {
        preserveScroll: true,
        onSuccess: () => item.url && router.visit(item.url),
    });
}

function readAll() {
    openMenu.value = null;
    router.post('/notifications/read-all', {}, { preserveScroll: true });
}
</script>

<template>
    <header class="sticky top-0 z-20 border-b border-line/80 bg-cream/85 backdrop-blur">
        <div class="flex h-16 items-center gap-3 px-5 sm:px-8">
            <button type="button" class="rounded-lg p-2 text-muted transition hover:bg-peach/50 hover:text-ink lg:hidden" aria-label="Buka menu" @click="$emit('toggle-sidebar')">
                <Icon name="menu" :size="20" />
            </button>

            <div class="hidden items-center gap-2 text-xs text-muted sm:flex">
                <span class="inline-flex h-1.5 w-1.5 rounded-full bg-sage-ink/60" />
                <span>Ruang kerja {{ user?.role_label }}</span>
            </div>

            <div class="ml-auto flex items-center gap-1.5">
                <div class="relative">
                    <button
                        type="button"
                        class="relative rounded-xl p-2.5 text-muted transition hover:bg-peach/50 hover:text-ink"
                        aria-label="Notifikasi"
                        @click="toggleMenu('notifications')"
                    >
                        <Icon name="bell" :size="19" />
                        <span
                            v-if="notifications?.unread"
                            class="absolute top-1 right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-terracotta px-1 text-[10px] font-semibold text-ivory"
                        >
                            {{ notifications.unread > 9 ? '9+' : notifications.unread }}
                        </span>
                    </button>

                    <div v-if="openMenu === 'notifications'" class="absolute right-0 mt-2 w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-line bg-ivory paper-shadow">
                        <div class="flex items-center justify-between border-b border-line px-4 py-3">
                            <p class="text-sm font-semibold text-ink">Notifikasi</p>
                            <button v-if="notifications?.unread" type="button" class="text-xs font-medium text-terracotta hover:underline" @click="readAll">
                                Tandai semua dibaca
                            </button>
                        </div>
                        <div class="max-h-80 overflow-y-auto">
                            <button
                                v-for="item in notifications?.items || []"
                                :key="item.id"
                                type="button"
                                class="flex w-full gap-3 border-b border-line/60 px-4 py-3 text-left transition last:border-0 hover:bg-peach/30"
                                @click="readNotification(item)"
                            >
                                <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full" :class="item.read_at ? 'bg-line' : 'bg-terracotta'" />
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-medium text-ink">{{ item.title }}</span>
                                    <span class="mt-0.5 block line-clamp-2 text-xs leading-snug text-muted">{{ item.message }}</span>
                                    <span class="mt-1 block text-[10px] text-muted/70">{{ item.created_at }}</span>
                                </span>
                            </button>
                            <p v-if="!notifications?.items?.length" class="px-4 py-8 text-center text-xs text-muted">Belum ada notifikasi.</p>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <button
                        type="button"
                        class="flex items-center gap-2 rounded-xl py-1.5 pr-2 pl-1.5 transition hover:bg-peach/50"
                        @click="toggleMenu('user')"
                    >
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-sage text-xs font-semibold text-sage-ink">
                            {{ user?.name?.charAt(0)?.toUpperCase() }}
                        </span>
                        <span class="hidden text-left sm:block">
                            <span class="block max-w-[10rem] truncate text-xs font-medium text-ink">{{ user?.name }}</span>
                            <span class="block text-[10px] text-muted">{{ user?.role_label }}</span>
                        </span>
                        <Icon name="chevron-down" :size="14" class="hidden text-muted sm:block" />
                    </button>

                    <div v-if="openMenu === 'user'" class="absolute right-0 mt-2 w-60 overflow-hidden rounded-2xl border border-line bg-ivory paper-shadow">
                        <div class="border-b border-line px-4 py-3">
                            <p class="truncate text-sm font-medium text-ink">{{ user?.name }}</p>
                            <p class="truncate text-xs text-muted">{{ user?.email }}</p>
                        </div>
                        <Link href="/logout" method="post" as="button" class="flex w-full items-center gap-2.5 px-4 py-3 text-left text-sm text-red-ink transition hover:bg-red-soft/60">
                            <Icon name="logout" :size="16" />
                            Keluar
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <button v-if="openMenu" type="button" class="fixed inset-0 z-10 cursor-default" aria-hidden="true" @click="openMenu = null" />
    </header>
</template>
