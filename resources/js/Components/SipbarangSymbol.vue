<script setup>
defineProps({
    size: { type: [Number, String], default: 28 },
});
</script>

<template>
    <!-- SiPBarang symbol logo — inline SVG, no external file needed -->
    <svg
        :width="size"
        :height="size"
        viewBox="0 0 256 256"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
    >
        <!-- blok S: near-black (#17130F) -->
        <rect x="69"  y="27"  width="34" height="34" rx="6" fill="#17130F"/>
        <rect x="111" y="27"  width="34" height="34" rx="6" fill="#17130F"/>
        <rect x="69"  y="69"  width="34" height="34" rx="6" fill="#17130F"/>
        <rect x="69"  y="111" width="34" height="34" rx="6" fill="#17130F"/>
        <rect x="111" y="111" width="34" height="34" rx="6" fill="#17130F"/>
        <rect x="153" y="111" width="34" height="34" rx="6" fill="#17130F"/>
        <rect x="153" y="153" width="34" height="34" rx="6" fill="#17130F"/>
        <rect x="111" y="195" width="34" height="34" rx="6" fill="#17130F"/>
        <rect x="153" y="195" width="34" height="34" rx="6" fill="#17130F"/>
        <!-- dua blok aksen terracotta (#C87955) -->
        <rect x="153" y="6"   width="34" height="34" rx="6" fill="#C87955"/>
        <rect x="69"  y="216" width="34" height="34" rx="6" fill="#C87955"/>
    </svg>
</template>
