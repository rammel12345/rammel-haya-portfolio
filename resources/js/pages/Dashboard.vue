<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowUpRight, FolderOpen, Inbox, Eye } from '@lucide/vue';
import ProjectRow from '@/components/ProjectRow.vue';
import type { Project } from '@/types/portfolio';
defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard Overview', href: '/dashboard' }],
    },
});
defineProps<{
    total: number;
    published: number;
    messages: number;
    unread: number;
    recent: Project[];
}>();
</script>
<template>
    <Head title="Dashboard Overview" />
    <main class="admin-panel">
        <div class="admin-heading">
            <div>
                <h1>Overview</h1>
                <p>Portfolio activity and recently saved work.</p>
            </div>
            <Link href="/admin/projects" class="cta"
                >Manage Projects <ArrowUpRight :size="16"
            /></Link>
        </div>
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="stat">
                <FolderOpen />Projects<strong>{{ total }}</strong>
                <p>{{ total - published }} drafts</p>
            </div>
            <div class="stat">
                <Eye />Published<strong>{{ published }}</strong
                ><Link href="/"
                    >View portfolio
                    <ArrowUpRight class="float-none! inline-block! size-3.5!"
                /></Link>
            </div>
            <div class="stat">
                <Inbox />Unread<strong>{{ unread }}</strong
                ><Link href="/admin/inbox"
                    >{{ messages }}
                    {{ messages === 1 ? 'message' : 'messages' }}
                    <ArrowUpRight class="float-none! inline-block! size-3.5!"
                /></Link>
            </div>
        </div>
        <h2 class="mt-12 mb-4 text-xl font-semibold tracking-tight">
            Recently updated
        </h2>
        <ProjectRow
            v-for="project in recent"
            :key="project.id"
            :project="project"
        />
        <p v-if="!recent.length" class="empty">No projects yet.</p>
    </main>
</template>
