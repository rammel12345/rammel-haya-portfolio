<script setup lang="ts">
import { Pencil, Trash2, Plus } from '@lucide/vue';
import { toast } from 'vue-sonner';
import ProjectForm from '@/components/ProjectForm.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ProjectRow from '@/components/ProjectRow.vue';
import type { Project } from '@/types/portfolio';
defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Manage Projects', href: '/admin/projects' }],
    },
});
const props = defineProps<{ projects: Project[] }>();
const query = ref('');
const category = ref('');
const categories = computed(() =>
    [...new Set(props.projects.map((p) => p.category))].sort(),
);
const visible = computed(() =>
    props.projects.filter(
        (p) =>
            (!category.value || category.value === p.category) &&
            [p.title, p.description, ...p.technologies]
                .join(' ')
                .toLowerCase()
                .includes(query.value.trim().toLowerCase()),
    ),
);
const editing = ref<Project | null>(null);
const editor = ref(false);
const confirmDialog = ref<HTMLDialogElement>();
const removing = ref<Project | null>(null);
const deleting = ref(false);
function edit(project: Project | null) {
    editing.value = project;
    editor.value = true;
    window.scrollTo({ top: 0, behavior: 'instant' });
}
function resetList() {
    editor.value = false;
    query.value = '';
    category.value = '';
}
function destroy() {
    if (!removing.value || deleting.value) return;
    deleting.value = true;
    router.delete('/admin/projects/' + removing.value.id, {
        onSuccess: resetList,
        onError: () => toast.error('Could not delete this project.'),
        onFinish: () => {
            deleting.value = false;
            confirmDialog.value?.close();
        },
    });
}
</script>
<template>
    <Head title="Manage Projects" />
    <main class="admin-panel">
        <ProjectForm
            v-if="editor"
            :project="editing"
            @close="editor = false"
            @saved="resetList"
        />
        <template v-else>
            <div class="admin-heading">
                <div>
                    <h1>Manage Projects</h1>
                    <p>
                        {{ projects.length }} saved ·
                        {{ projects.filter((p) => p.is_published).length }}
                        published
                    </p>
                </div>
                <button class="cta" @click="edit(null)">
                    <Plus :size="17" /> Add Project
                </button>
            </div>
            <div class="mb-6 grid gap-3 sm:grid-cols-[1fr_minmax(140px,32%)]">
                <input
                    v-model="query"
                    type="search"
                    class="field"
                    placeholder="Search projects"
                    aria-label="Search projects"
                />
                <select
                    v-model="category"
                    class="field"
                    aria-label="Filter category"
                >
                    <option value="">All categories</option>
                    <option v-for="item in categories" :key="item">
                        {{ item }}
                    </option>
                </select>
            </div>
            <ProjectRow
                v-for="project in visible"
                :key="project.id"
                :project="project"
            >
                <div class="row-actions flex gap-1">
                    <button
                        type="button"
                        :aria-label="'Edit ' + project.title"
                        class="rounded-lg p-2.5 hover:bg-muted"
                        @click="edit(project)"
                    >
                        <Pencil :size="17" />
                    </button>
                    <button
                        type="button"
                        :aria-label="'Delete ' + project.title"
                        class="rounded-lg p-2.5 hover:bg-muted"
                        @click="
                            removing = project;
                            confirmDialog?.showModal();
                        "
                    >
                        <Trash2 :size="17" />
                    </button>
                </div>
            </ProjectRow>
            <p v-if="!visible.length" class="empty" role="status">
                {{
                    projects.length
                        ? 'No matches. Try another search or category.'
                        : 'No projects yet.'
                }}
            </p>
            <dialog
                ref="confirmDialog"
                class="m-auto w-[90%] max-w-md rounded-2xl border bg-background p-7 text-foreground backdrop:bg-black/50"
                aria-labelledby="confirmation"
            >
                <h2
                    id="confirmation"
                    class="text-2xl font-semibold tracking-tight"
                >
                    Delete project?
                </h2>
                <p class="my-5 wrap-anywhere">
                    “{{ removing?.title }}” and its uploaded image will be
                    permanently deleted.
                </p>
                <div class="flex gap-3">
                    <button
                        class="cta outline-btn"
                        :disabled="deleting"
                        @click="confirmDialog?.close()"
                    >
                        Cancel</button
                    ><button class="cta" :disabled="deleting" @click="destroy">
                        {{ deleting ? 'Deleting…' : 'Delete project' }}
                    </button>
                </div>
            </dialog>
        </template>
    </main>
</template>
