<script setup lang="ts">
import {Head} from '@inertiajs/vue3';
import {computed,ref} from 'vue';
import ProjectRow from '@/components/ProjectRow.vue';
import type {Project} from '@/types/portfolio';
defineOptions({layout:{breadcrumbs:[{title:'Manage Projects',href:'/admin/projects'}]}});
const props=defineProps<{projects:Project[]}>();
const query=ref('');
const category=ref('');
const categories=computed(()=>[...new Set(props.projects.map(p=>p.category))].sort());
const visible=computed(()=>props.projects.filter(p=>
    (!category.value||category.value===p.category) &&
    [p.title,p.description,...p.technologies].join(' ').toLowerCase().includes(query.value.trim().toLowerCase())
));
</script>
<template>
<Head title="Manage Projects"/>
<main class="admin-panel">
<div class="admin-heading">
<div><h1>Manage Projects</h1><p>{{projects.length}} saved · {{projects.filter(p=>p.is_published).length}} published</p></div>
</div>
<div class="mb-6 grid gap-3 sm:grid-cols-[1fr_minmax(140px,32%)]">
<input v-model="query" type="search" class="field" placeholder="Search projects" aria-label="Search projects">
<select v-model="category" class="field" aria-label="Filter category"><option value="">All categories</option><option v-for="item in categories" :key="item">{{item}}</option></select>
</div>
<ProjectRow v-for="project in visible" :key="project.id" :project="project"/>
<p v-if="!visible.length" class="empty" role="status">{{projects.length?'No matches. Try another search or category.':'No projects yet.'}}</p>
</main>
</template>
