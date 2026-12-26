<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowDown,
    Download,
    ArrowUp,
    ArrowUpRight,
    CodeXml,
    Database,
    GitBranch,
    GraduationCap,
    LayoutGrid,
    List,
    PanelsTopLeft,
    Terminal,
    Braces,
} from '@lucide/vue';
import { onMounted, onUnmounted, ref } from 'vue';
import ContactForm from '@/components/ContactForm.vue';
import PortfolioHeader from '@/components/PortfolioHeader.vue';
import ProjectCover from '@/components/ProjectCover.vue';
import type { Project } from '@/types/portfolio';
defineProps<{ projects: Project[] }>();
const list = ref(false);
const skills = [
    {
        name: 'Web',
        detail: 'Vue 3, React, JavaScript, HTML, CSS, Pinia and Chart.js',
        icon: CodeXml,
    },
    {
        name: 'Desktop',
        detail: 'Electron and electron-builder',
        icon: PanelsTopLeft,
    },
    {
        name: 'Mobile',
        detail: 'Android, Kotlin, MediaPipe Pose and ONNX Runtime Mobile',
        icon: Terminal,
    },
    {
        name: 'Machine learning',
        detail: 'Python and scikit-learn with SVM and Random Forest',
        icon: Braces,
    },
    {
        name: 'Backend and data',
        detail: 'Firebase, PostgreSQL, row-level security, SQLite and REST APIs',
        icon: Database,
    },
    {
        name: 'Development tools',
        detail: 'Git, SQL and Java fundamentals',
        icon: GitBranch,
    },
];
let observer: IntersectionObserver | undefined;
onMounted(() => {
    observer = new IntersectionObserver((entries) => {
        for (const entry of entries)
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer?.unobserve(entry.target);
            }
    });
    document.querySelectorAll('.reveal').forEach((el) => observer?.observe(el));
    if (location.hash)
        document
            .getElementById(location.hash.slice(1))
            ?.scrollIntoView({ behavior: 'instant' });
});
onUnmounted(() => observer?.disconnect());
</script>
<template>
    <Head title="Full-Stack Developer"
        ><meta
            name="description"
            content="Selected projects, skills and contact information for Rammel Haya, full-stack developer and Information Systems student at Caraga State University."
    /></Head>
    <div id="home">
        <a href="#projects" class="sr-only focus:not-sr-only"
            >Skip to projects</a
        >
        <PortfolioHeader />
        <main class="folio-wrap">
            <section class="hero" aria-labelledby="hero-title">
                <div class="hero-copy">
                    <p class="eyebrow">
                        <span class="dash"></span>Full-Stack Developer
                    </p>
                    <h1 id="hero-title">Rammel Haya<span>.</span></h1>
                    <p class="hero-text">
                        I co-founded STREAM Tech and developed Disaster Connect,
                        a web app for disaster response in Butuan City.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a class="cta" href="#projects"
                            >View projects <ArrowDown :size="17"
                        /></a>
                        <a
                            class="cta outline-btn"
                            href="https://github.com/rammel12345"
                            rel="noreferrer"
                            ><svg
                                viewBox="0 0 24 24"
                                width="18"
                                height="18"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path
                                    d="M9 22v-3.6C4 20 4 16 2 15m13 7v-3.9a3 3 0 0 0-.85-2.2c3.4-.38 6.85-1.7 6.85-7.1a5.5 5.5 0 0 0-1.5-3.8 5.1 5.1 0 0 0-.1-4S18.2.65 15 2.6a14 14 0 0 0-6 0C5.8.65 4.6 1 4.6 1a5.1 5.1 0 0 0-.1 4A5.5 5.5 0 0 0 3 8.8c0 5.4 3.45 6.72 6.85 7.1A3 3 0 0 0 9 18.4"
                                /></svg
                            >GitHub <ArrowUpRight :size="15"
                        /></a>
                    </div>
                </div>
                <div class="portrait">
                    <img
                        src="/profile-color.png"
                        alt="Rammel Haya"
                        width="1254"
                        height="1254"
                        fetchpriority="high"
                    />
                </div>
            </section>
            <section id="projects" class="folio-section">
                <div class="section-head">
                    <h2>
                        Selected projects<sup>{{
                            String(projects.length).padStart(2, '0')
                        }}</sup>
                    </h2>
                    <div
                        class="view-mode"
                        role="group"
                        aria-label="Project layout"
                    >
                        <button
                            aria-label="Grid view"
                            :aria-pressed="!list"
                            @click="list = false"
                        >
                            <LayoutGrid :size="17" />
                        </button>
                        <button
                            aria-label="List view"
                            :aria-pressed="list"
                            @click="list = true"
                        >
                            <List :size="19" />
                        </button>
                    </div>
                </div>
                <div
                    v-if="projects.length"
                    class="work-grid"
                    :class="{ 'work-list': list }"
                >
                    <Link
                        v-for="project in projects"
                        :key="project.id"
                        :href="'/projects/' + project.slug"
                        class="work-item group"
                    >
                        <ProjectCover :project="project" />
                        <div class="min-w-0 flex-1">
                            <div
                                class="flex items-center justify-between gap-3"
                            >
                                <h3>{{ project.title }}</h3>
                                <ArrowUpRight
                                    class="shrink-0 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                                    :size="22"
                                />
                            </div>
                            <p class="mt-1.5 text-sm text-muted-foreground">
                                {{ project.category }}
                                <span v-if="project.is_featured">
                                    · Featured</span
                                >
                            </p>
                            <p
                                v-if="!list"
                                class="mt-3 line-clamp-2 text-[15px] leading-relaxed"
                            >
                                {{ project.description }}
                            </p>
                        </div>
                    </Link>
                </div>
                <p v-else class="rounded-2xl bg-muted p-10 text-center">
                    No projects published yet.
                </p>
            </section>
            <section id="about" class="folio-section reveal">
                <div class="section-head"><h2>About me</h2></div>
                <div class="about-grid">
                    <p
                        class="text-xl leading-relaxed tracking-tight md:text-3xl md:leading-snug"
                    >
                        I study Information Systems at Caraga State University.
                        My work connects people who need to share information
                        across a distance, from stroke patients and their
                        therapists to residents and disaster response teams.
                    </p>
                    <div class="edu">
                        <GraduationCap class="mb-7" />
                        <div class="eyebrow">Education</div>
                        <h3 class="mt-3">BS Information Systems</h3>
                        <p class="mt-1 text-muted-foreground">
                            Caraga State University
                        </p>
                    </div>
                </div>
            </section>
            <section id="experience" class="folio-section reveal">
                <div class="section-head">
                    <h2>Experience</h2>
                    <a class="cta small" href="/Rammel-Haya-CV.pdf" download
                        >Download CV <Download :size="16"
                    /></a>
                </div>
                <div class="experience-row">
                    <h3>Co-Founder &amp; Chief Marketing Officer</h3>
                    <p>STREAM Tech · 2026</p>
                    <p>
                        I co-founded the startup behind STREAM, an AI-assisted
                        platform for stroke rehabilitation at home.
                    </p>
                </div>
                <div class="experience-row">
                    <h3>Full-Stack Developer</h3>
                    <p>Disaster Connect</p>
                    <p>
                        I developed a web app that brings incident reports,
                        evacuation monitoring and hazard analysis together for
                        disaster response in Butuan City.
                    </p>
                </div>
                <div class="experience-row">
                    <h3>Full-stack development</h3>
                    <p>IT 110 · Portfolio and dashboard</p>
                    <p>
                        My portfolio started as a static HTML and CSS site. Now
                        I can publish projects and read messages in a Vue
                        dashboard. Laravel validates each submission and saves
                        it in SQLite.
                    </p>
                </div>
            </section>
            <section class="folio-section reveal">
                <div class="section-head"><h2>Recognition</h2></div>
                <div class="experience-row">
                    <h3>2nd Runner-Up</h3>
                    <p>STREAM Tech · DICT</p>
                    <p>
                        Philippine Startup Challenge Regional Pitching
                        Competition
                    </p>
                </div>
                <div class="experience-row">
                    <h3>3rd Place</h3>
                    <p>CSU-TBI · May 2026</p>
                    <p>
                        Pagsanyog 2026 University-Wide Startup Pitching
                        Competition
                    </p>
                </div>
            </section>
            <section id="skills" class="folio-section reveal">
                <div class="section-head"><h2>Technical skills</h2></div>
                <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
                    <div
                        v-for="skill in skills"
                        :key="skill.name"
                        class="rounded-xl border p-5 md:p-7"
                    >
                        <component :is="skill.icon" :size="23" class="mb-8" />
                        <h3>{{ skill.name }}</h3>
                        <p class="mt-1 text-sm text-muted-foreground">
                            {{ skill.detail }}
                        </p>
                    </div>
                </div>
            </section>
            <section id="contact" class="folio-section reveal">
                <ContactForm />
            </section>
        </main>
        <footer
            class="folio-wrap flex flex-wrap items-center justify-between gap-6 border-t py-8 text-sm"
        >
            <span>© {{ new Date().getFullYear() }} Rammel Haya</span>
            <div class="flex items-center gap-5">
                <a href="https://github.com/rammel12345">GitHub</a
                ><a :href="$page.props.auth.user ? '/dashboard' : '/login'">{{
                    $page.props.auth.user ? 'Dashboard' : 'Sign in'
                }}</a
                ><a href="#home" aria-label="Back to top"
                    ><ArrowUp :size="19"
                /></a>
            </div>
        </footer>
    </div>
</template>
