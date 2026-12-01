<script setup>
import { ref } from 'vue';
import AppSidebar from '@/Components/AppSidebar.vue';
import AppTopbar from '@/Components/AppTopbar.vue';
import Toast from '@/Components/Toast.vue';

const sidebarOpen = ref(false);
</script>

<template>
    <div class="min-h-screen bg-cream">
        <AppSidebar :open="sidebarOpen" @close="sidebarOpen = false" />
        <div class="lg:pl-[264px]">
            <AppTopbar @toggle-sidebar="sidebarOpen = !sidebarOpen" />
            <main class="mx-auto w-full max-w-[1400px] px-5 py-7 sm:px-8 sm:py-9">
                <slot />
            </main>
        </div>
        <Toast />
    </div>
</template>
