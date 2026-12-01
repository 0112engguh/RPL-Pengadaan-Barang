<script setup>
defineProps({
    variant: { type: String, default: 'empty' },
    class: { type: String, default: 'h-48 w-auto' },
});
</script>

<template>
    <svg :class="class" viewBox="0 0 320 240" role="img" aria-hidden="true">
        <template v-if="variant === 'hero'">
            <path d="M28 206c18-6 40-4 58-2 30 3 58 6 92 3 31-3 62-10 94-5 8 1 14 3 20 5" class="art-line" />
            <path d="M74 190V104c0-12 9-21 21-21h78c12 0 21 9 21 21v86" fill="#FFE6C8" class="art-line" />
            <path d="M74 104c10 6 20 8 32 8 22 0 34-9 44-9 14 0 22 10 44 10" class="art-line" />
            <path d="M96 83h86M96 96h54" class="art-line" />
            <path d="M74 150h120" class="art-line" opacity=".5" />
            <rect x="96" y="122" width="76" height="44" rx="3" fill="#FFF8EF" class="art-line" />
            <path d="M104 132h26M104 140h44M104 148h34M104 156h20" class="art-line" opacity=".65" />
            <path d="M226 190v-48c0-8 6-14 14-14h30c8 0 14 6 14 14v48" fill="#FFF8EF" class="art-line" />
            <path d="M226 152h58M226 166h58" class="art-line" opacity=".5" />
            <path d="M242 128v-14c0-6 5-11 11-11s11 5 11 11v14" class="art-line" />
            <path d="M236 128h32" class="art-line" />
            <path d="M44 190h232" class="art-line" />
            <path d="M190 190c4-20 12-36 28-44" class="art-line" />
            <path d="M206 138c-3-10 1-18 8-22 2 9-1 17-8 22z" fill="#17130F" stroke="none" />
            <path d="M198 158c-9-3-14-9-14-17 9 2 14 8 14 17z" fill="#17130F" stroke="none" />
            <circle cx="63" cy="61" r="13" fill="#17130F" stroke="none" />
            <path d="M63 74v18M56 92h14" class="art-line" />
            <path d="M262 62c7 3 11 9 11 17-8-2-12-8-11-17z" fill="#17130F" stroke="none" />
            <path d="M270 45v-8M284 58l7-4M286 73l8 1" class="art-line" />
        </template>

        <template v-else-if="variant === 'success'">
            <path d="M44 196c40-4 78 6 120 2 44-4 80-2 114 3" class="art-line" />
            <path d="M84 168 178 74l54 54-94 94z" fill="#FFF8EF" class="art-line" />
            <path d="m178 74 8 46-46-8" fill="#FFE6C8" class="art-line" />
            <path d="m178 74-84 94 54 54" class="art-line" />
            <circle cx="228" cy="76" r="38" fill="#E8F0E2" class="art-line" />
            <path d="m210 77 12 13 25-28" class="art-line" />
            <path d="M104 46c10-10 22-14 34-12" class="art-line" />
            <path d="M250 138c10 2 18 8 22 17" class="art-line" />
            <path d="M76 132c-8 2-14 7-18 14" class="art-line" />
        </template>

        <template v-else-if="variant === 'denied'">
            <path d="M42 198c42-5 80 5 120 1 42-4 78-2 112 2" class="art-line" />
            <path d="M160 32 232 58v58c0 42-32 68-72 84-40-16-72-42-72-84V58z" fill="#F8E4E0" class="art-line" />
            <rect x="132" y="108" width="56" height="46" rx="5" fill="#FFF8EF" class="art-line" />
            <path d="M144 108V94c0-10 7-17 16-17s16 7 16 17v14" class="art-line" />
            <circle cx="160" cy="128" r="4" fill="#17130F" stroke="none" />
            <path d="M160 132v10" class="art-line" />
            <path d="M66 90 50 76M254 90l16-14M62 160l-18 6M258 160l18 6" class="art-line" />
        </template>

        <template v-else-if="variant === 'notfound'">
            <path d="M46 198c40-4 76 5 116 1 42-4 80-2 112 2" class="art-line" />
            <path d="M88 58h104l36 36v96H88z" fill="#FFF8EF" class="art-line" />
            <path d="M192 58v36h36" fill="#FFE6C8" class="art-line" />
            <path d="M108 120h72M108 136h52M108 152h64" class="art-line" opacity=".65" />
            <circle cx="206" cy="160" r="34" fill="#FFE6C8" class="art-line" />
            <path d="m230 186 22 22" class="art-line" />
            <path d="M196 150c6-6 14-8 22-5" class="art-line" />
        </template>

        <template v-else-if="variant === 'truck'">
            <path d="M38 196c40-4 78 5 120 1 42-4 80-2 116 3" class="art-line" />
            <path d="M52 104h96v66H52z" fill="#FFE6C8" class="art-line" />
            <path d="M148 120h38l28 28v22h-66z" fill="#FFF8EF" class="art-line" />
            <path d="M160 132h24l16 16h-40z" class="art-line" />
            <circle cx="88" cy="176" r="15" fill="#FFF8EF" class="art-line" />
            <circle cx="190" cy="176" r="15" fill="#FFF8EF" class="art-line" />
            <path d="M52 128h96M52 146h96" class="art-line" opacity=".45" />
            <path d="M64 104V82h46v22" class="art-line" />
            <path d="M74 82V68h28v14" class="art-line" />
            <path d="M240 84c8 4 12 11 11 20-8-3-12-10-11-20z" fill="#17130F" stroke="none" />
        </template>

        <template v-else-if="variant === 'docs'">
            <path d="M42 198c42-4 78 5 120 1 42-4 78-2 114 3" class="art-line" />
            <path d="M96 48h94l34 34v110H96z" fill="#FFF8EF" class="art-line" />
            <path d="M190 48v34h34" fill="#FFE6C8" class="art-line" />
            <path d="M116 106h70M116 124h50M116 142h62M116 160h40" class="art-line" opacity=".6" />
            <path d="M72 72h-20v110h20" class="art-line" />
            <path d="M240 108h22v82h-22" class="art-line" />
            <circle cx="250" cy="92" r="16" fill="#17130F" stroke="none" />
            <path d="m242 92 6 6 11-13" stroke="#FFF8EF" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round" />
        </template>

        <template v-else>
            <path d="M42 196c42-4 78 5 120 1 42-4 78-2 114 3" class="art-line" />
            <path d="M92 122 130 84h60l38 38-48 62h-40z" fill="#FFF8EF" class="art-line" />
            <path d="M92 122h72l24-38" fill="#FFE6C8" class="art-line" />
            <path d="M130 84v38l34 62" class="art-line" opacity=".55" />
            <path d="M202 84l-38 38" class="art-line" opacity=".55" />
            <path d="M86 70h20M96 60v20" class="art-line" />
            <path d="M232 58c8 3 12 9 12 18-9-2-13-8-12-18z" fill="#17130F" stroke="none" />
            <path d="M60 164c-8 0-14 5-16 12 8 1 14-3 16-12z" fill="#17130F" stroke="none" />
        </template>
    </svg>
</template>
