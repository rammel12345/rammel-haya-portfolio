<script setup lang="ts">
import { ArrowUpRight, Menu, X } from '@lucide/vue';
import { ref } from 'vue';
import ThemeToggle from '@/components/ThemeToggle.vue';
const open = ref(false);
const links = ['Projects', 'About', 'Experience', 'Skills'];
</script>
<template>
    <header class="masthead" @keydown.esc="open = false">
        <div class="folio-wrap mast-inner">
            <a
                href="/#home"
                class="wordmark"
                aria-label="RH. Rammel Haya home"
                @click="open = false"
                >RH<span>.</span></a
            >
            <nav id="site-nav" aria-label="Portfolio" :class="{ open }">
                <a
                    v-for="link in links"
                    :key="link"
                    :href="'/#' + link.toLowerCase()"
                    @click="open = false"
                    >{{ link }}</a
                >
            </nav>
            <div class="flex items-center gap-3 sm:gap-6">
                <ThemeToggle />
                <a href="/#contact" class="cta small" @click="open = false"
                    >Get in touch <ArrowUpRight :size="16"
                /></a>
                <button
                    type="button"
                    class="p-1.5 md:hidden"
                    aria-controls="site-nav"
                    :aria-expanded="open"
                    aria-label="Toggle navigation"
                    @click="open = !open"
                >
                    <X v-if="open" /><Menu v-else />
                </button>
            </div>
        </div>
    </header>
</template>
