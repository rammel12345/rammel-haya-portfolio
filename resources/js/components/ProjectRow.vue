<script setup lang="ts">
import ProjectCover from '@/components/ProjectCover.vue';
import type { Project } from '@/types/portfolio';
defineProps<{ project: Project }>();
</script>
<template>
    <article class="project-row">
        <div class="thumb w-17 shrink-0 sm:w-24">
            <ProjectCover :project="project" />
        </div>
        <div class="min-w-0 flex-1 wrap-anywhere">
            <h3 class="font-semibold tracking-tight">{{ project.title }}</h3>
            <p class="mt-1 text-sm text-muted-foreground">
                {{ project.category }}
                <span v-if="project.is_featured"> · Featured</span>
            </p>
        </div>
        <span class="tag">{{
            project.is_published ? 'Published' : 'Draft'
        }}</span>
        <slot />
    </article>
</template>
