<script setup lang="ts">
import type { Project } from '@/types/portfolio';
defineProps<{ project: Project }>();
</script>
<template>
    <div
        class="project-cover"
        :class="{
            'cover-light':
                project.slug === 'disaster-connect' ||
                project.slug === 'student-information',
        }"
    >
        <img
            v-if="project.image_url"
            :src="project.image_url"
            :alt="project.image_caption || project.title + ' preview'"
            :class="{ bundled: project.image_caption }"
            loading="lazy"
        />
        <template v-else>
            <svg
                v-if="project.slug === 'disaster-connect'"
                viewBox="0 0 640 360"
                aria-hidden="true"
            >
                <g
                    stroke="currentColor"
                    stroke-width="1"
                    fill="none"
                    opacity=".55"
                    transform="rotate(-26 320 180)"
                >
                    <path
                        v-for="n in 57"
                        :key="n"
                        :d="
                            'M -150 ' +
                            (n * 9 - 240) +
                            ' C 170 ' +
                            (n * 11 + 185) +
                            ' 170 ' +
                            (n * 6 - 210) +
                            ' 350 ' +
                            (n * 10 - 40) +
                            ' S 530 ' +
                            (n * 14 - 275) +
                            ' 850 ' +
                            (n * 10 - 120)
                        "
                    />
                </g>
            </svg>
            <svg v-else viewBox="0 0 640 360" aria-hidden="true">
                <g fill="none" stroke="currentColor" stroke-width="1.2">
                    <path
                        v-for="n in 58"
                        :key="n"
                        :opacity="0.25 + n / 85"
                        :d="
                            'M-10 ' +
                            (100 + n * 3.7) +
                            ' C 165 ' +
                            (380 - n * 5) +
                            ' 250 ' +
                            (-150 + n * 10) +
                            ' 395 ' +
                            (165 + n * 2) +
                            ' S 620 ' +
                            (50 + n * 6) +
                            ' 690 ' +
                            (140 - n * 3)
                        "
                    />
                </g>
            </svg>
            <span class="cover-tag">Placeholder</span>
        </template>
    </div>
</template>
