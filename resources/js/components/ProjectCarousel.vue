<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, ArrowUpRight } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import ProjectCover from '@/components/ProjectCover.vue';
import type { Project } from '@/types/portfolio';

const props = defineProps<{ projects: Project[] }>();
const index = ref(0);
const current = computed(() => props.projects[index.value]);
const direction = ref('next');
let touchStart: { x: number; y: number } | null = null;

watch(() => props.projects, () => {
    index.value = Math.min(index.value, Math.max(0, props.projects.length - 1));
});

function select(next: number) {
    if (props.projects.length < 2) return;
    direction.value = next < index.value ? 'previous' : 'next';
    index.value = (next + props.projects.length) % props.projects.length;
}

function onKey(event: KeyboardEvent) {
    if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
        event.preventDefault();
        select(index.value + (event.key === 'ArrowRight' ? 1 : -1));
    }
}

function startTouch(event: TouchEvent) {
    const touch = event.changedTouches[0];
    touchStart = { x: touch.clientX, y: touch.clientY };
}

function endTouch(event: TouchEvent) {
    if (!touchStart) return;
    const touch = event.changedTouches[0];
    const distance = touch.clientX - touchStart.x;
    if (Math.abs(distance) > 60 && Math.abs(distance) > Math.abs(touch.clientY - touchStart.y)) {
        select(index.value + (distance < 0 ? 1 : -1));
    }
    touchStart = null;
}
</script>

<template>
    <section id="projects" class="folio-section project-carousel" aria-labelledby="projects-title" aria-roledescription="carousel" @keydown="onKey">
        <div class="section-head">
            <h2 id="projects-title">Selected projects</h2>
            <div v-if="projects.length > 1" class="carousel-arrows" role="group" aria-label="Project navigation">
                <button type="button" aria-label="Previous project" aria-controls="project-slide" @click="select(index - 1)"><ArrowLeft :size="22" /></button>
                <button type="button" aria-label="Next project" aria-controls="project-slide" @click="select(index + 1)"><ArrowRight :size="22" /></button>
            </div>
        </div>
        <div v-if="current" class="carousel-window" @touchstart.passive="startTouch" @touchend.passive="endTouch" @touchcancel="touchStart = null">
            <Transition :name="'project-' + direction" mode="out-in">
                <article id="project-slide" :key="current.id" class="project-slide" role="group" aria-roledescription="slide" :aria-label="`${index + 1} of ${projects.length}`">
                    <Link :href="'/projects/' + current.slug" class="carousel-image" :aria-label="'View ' + current.title"><ProjectCover :project="current" /></Link>
                    <div class="carousel-copy">
                        <p class="eyebrow">{{ current.category }}</p>
                        <h3>{{ current.title }}</h3>
                        <p class="carousel-description">{{ current.description }}</p>
                        <Link :href="'/projects/' + current.slug" class="carousel-link">View project <ArrowUpRight :size="19" /></Link>
                    </div>
                </article>
            </Transition>
        </div>
        <p v-else class="rounded-2xl bg-muted p-10 text-center">No projects published yet.</p>
        <div v-if="projects.length > 1" class="carousel-footer">
            <div class="carousel-dots" role="group" aria-label="Choose project">
                <button v-for="(project, position) in projects" :key="project.id" type="button" :aria-label="'Show ' + project.title" :aria-pressed="position === index" @click="select(position)"><span /></button>
            </div>
            <p class="carousel-position" aria-live="polite" aria-atomic="true">{{ index + 1 }} / {{ projects.length }} · {{ current?.title }}</p>
        </div>
    </section>
</template>

<style scoped>
.carousel-arrows { display:flex; gap:10px; }
.carousel-arrows button { display:grid; place-items:center; width:48px; height:48px; border:1px solid var(--line); border-radius:50%; transition:background .2s,color .2s; }
.carousel-arrows button:hover { background:var(--ink); color:var(--paper); }
button:focus-visible,a:focus-visible { outline:2px solid var(--ink); outline-offset:5px; }
.carousel-window { overflow:hidden; border:1px solid var(--line); border-radius:22px; background:var(--wash); }
.project-slide { display:grid; grid-template-columns:1.2fr 1fr; align-items:center; min-height:410px; }
.carousel-image { display:flex; align-items:center; padding:32px; min-width:0; align-self:stretch; }
.carousel-image :deep(.project-cover) { width:100%; box-shadow:0 12px 35px #0000000d; }
.carousel-image :deep(img) { object-fit:contain; }
.carousel-copy { padding:44px 40px 44px 16px; min-width:0; }
.carousel-copy h3 { margin:18px 0; font-size:clamp(28px,3vw,44px); line-height:1.1; }
.carousel-description { color:var(--sub); font-size:16px; line-height:1.75; white-space:pre-line; overflow-wrap:anywhere; }
.carousel-link { display:inline-flex; align-items:center; gap:12px; margin-top:28px; padding-bottom:6px; border-bottom:1px solid currentColor; font-weight:550; }
.carousel-footer { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-top:18px; }
.carousel-dots { display:flex; flex-wrap:wrap; }
.carousel-dots button { width:32px; height:36px; display:grid; place-items:center; }
.carousel-dots span { width:7px; height:7px; border-radius:50%; background:var(--sub); opacity:.35; transition:width .2s; }
.carousel-dots button[aria-pressed=true] span { width:22px; border-radius:5px; opacity:1; background:var(--ink); }
.carousel-position { font-size:13px; color:var(--sub); text-align:right; }
.project-next-enter-active,.project-previous-enter-active { transition:opacity .22s,transform .22s; }
.project-next-leave-active,.project-previous-leave-active { transition:opacity .15s,transform .15s; }
.project-next-enter-from,.project-previous-leave-to { opacity:0; transform:translateX(24px); }
.project-next-leave-to,.project-previous-enter-from { opacity:0; transform:translateX(-24px); }
@media(max-width:760px) {
    .project-slide { grid-template-columns:1fr; min-height:0; }
    .carousel-image { padding:20px 20px 0; }
    .carousel-copy { padding:28px 24px 32px; }
    .carousel-arrows { gap:6px; }
    .carousel-arrows button { width:40px; height:40px; }
    .carousel-position { max-width:50%; }
}
@media(prefers-reduced-motion:reduce) { * { transition:none !important; } }
</style>
