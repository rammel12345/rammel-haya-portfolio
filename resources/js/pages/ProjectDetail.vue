<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ArrowLeft, ArrowUpRight } from '@lucide/vue';
import PortfolioHeader from '@/components/PortfolioHeader.vue';
import ProjectCover from '@/components/ProjectCover.vue';
import { safeLink, type Project } from '@/types/portfolio';
defineProps<{ project: Project }>();
</script>
<template>
    <Head :title="project.title" /><PortfolioHeader />
    <main class="folio-wrap max-w-4xl! py-12 md:py-20">
        <a
            href="/#projects"
            class="inline-flex items-center gap-2 text-sm hover:underline"
            ><ArrowLeft :size="16" />All projects</a
        >
        <p class="eyebrow mt-14">{{ project.category }}</p>
        <h1
            class="my-5 text-5xl font-semibold tracking-tighter wrap-anywhere md:text-7xl"
        >
            {{ project.title }}
        </h1>
        <p
            class="max-w-2xl text-lg leading-relaxed wrap-anywhere whitespace-pre-line text-muted-foreground"
        >
            {{ project.description }}
        </p>
        <div class="my-8 flex flex-wrap gap-2">
            <span
                v-for="tech in project.technologies"
                :key="tech"
                class="tag"
                >{{ tech }}</span
            >
        </div>
        <figure v-if="project.image_caption && project.image_url">
            <a
                class="block"
                :href="project.image_url"
                target="_blank"
                rel="noopener"
                ><ProjectCover :project="project"
            /></a>
            <figcaption
                class="mt-3 flex flex-wrap justify-between gap-2 text-sm"
            >
                <span>{{ project.image_caption }}</span
                ><a
                    :href="project.image_url"
                    target="_blank"
                    rel="noopener"
                    class="underline"
                    >View full size</a
                >
            </figcaption>
        </figure>
        <ProjectCover v-else :project="project" />
        <div class="mt-8 flex flex-wrap gap-3">
            <a
                v-if="safeLink(project.project_url)"
                class="cta"
                :href="safeLink(project.project_url)"
                rel="noreferrer"
                >Visit project <ArrowUpRight :size="17"
            /></a>
            <a
                v-if="safeLink(project.github_url)"
                class="cta outline-btn"
                :href="safeLink(project.github_url)"
                rel="noreferrer"
                >Source code <ArrowUpRight :size="17"
            /></a>
        </div>
    </main>
</template>
