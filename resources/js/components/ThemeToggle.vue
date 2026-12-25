<script setup lang="ts">
import { Sun, Moon } from '@lucide/vue';
import { useAppearance } from '@/composables/useAppearance';
const { resolvedAppearance, updateAppearance } = useAppearance();
</script>
<template>
    <button
        type="button"
        class="grid size-10 cursor-pointer place-items-center rounded-full hover:bg-muted"
        :aria-label="
            resolvedAppearance === 'dark'
                ? 'Switch to light mode'
                : 'Switch to dark mode'
        "
        @click="
            updateAppearance(resolvedAppearance === 'dark' ? 'light' : 'dark')
        "
    >
        <Sun v-if="resolvedAppearance === 'dark'" :size="19" /><Moon
            v-else
            :size="19"
        />
    </button>
</template>
