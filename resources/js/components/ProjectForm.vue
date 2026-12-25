<script setup lang="ts">
import { FormKit } from '@formkit/vue';
import { router } from '@inertiajs/vue3';
import { onUnmounted, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import type { Project } from '@/types/portfolio';
const props = defineProps<{ project: Project | null }>();
const emit = defineEmits<{ close: []; saved: [] }>();
const p = props.project;
const title = ref(p?.title ?? '');
const category = ref(p?.category ?? '');
const description = ref(p?.description ?? '');
const tech = ref(p?.technologies.join(', ') ?? '');
const url = ref(p?.project_url ?? '');
const github = ref(p?.github_url ?? '');
const published = ref(p?.is_published ?? true);
const featured = ref(p?.is_featured ?? false);
const remove = ref(false);
const files = ref<{ file?: File; name: string }[]>([]);
const preview = ref('');
const busy = ref(false);
const errors = ref<string[]>([]);
function release() {
    if (preview.value) URL.revokeObjectURL(preview.value);
}
watch(files, (value) => {
    release();
    const image = value?.[0]?.file;
    preview.value =
        image &&
        ['image/jpeg', 'image/png', 'image/webp'].includes(image.type) &&
        image.size <= 2097152
            ? URL.createObjectURL(image)
            : '';
    if (image) remove.value = false;
});
onUnmounted(release);
function focusError() {
    requestAnimationFrame(() => {
        const field = document.querySelector<HTMLElement>(
            '.editor .formkit-outer:has(.formkit-message) :is(input,textarea)',
        );
        field?.focus();
        field?.scrollIntoView({ block: 'center' });
    });
}
function save() {
    if (busy.value) return;
    busy.value = true;
    errors.value = [];
    router.post(
        p ? '/admin/projects/' + p.id : '/admin/projects',
        {
            ...(p ? { _method: 'put' } : {}),
            title: title.value,
            category: category.value,
            description: description.value,
            technologies: tech.value
                .split(',')
                .map((t) => t.trim())
                .filter(Boolean),
            github_url: github.value,
            project_url: url.value,
            is_published: published.value,
            is_featured: featured.value,
            image: files.value?.[0]?.file ?? null,
            remove_image: remove.value,
        },
        {
            onSuccess: () => emit('saved'),
            onError: (messages) => {
                errors.value = Object.values(messages).flat();
                toast.error('Please check your project details.');
            },
            onFinish: () => {
                busy.value = false;
            },
        },
    );
}
</script>
<template>
    <div class="editor">
        <div class="admin-heading">
            <div>
                <h1>{{ project ? 'Edit Project' : 'Add Project' }}</h1>
                <p>Title, category and description are required.</p>
            </div>
        </div>
        <FormKit
            type="form"
            :actions="false"
            :disabled="busy"
            @submit="save"
            @submit-invalid="focusError"
        >
            <FormKit
                v-model="title"
                type="text"
                name="title"
                label="Title"
                validation="required|length:1,120"
                maxlength="120"
            />
            <FormKit
                v-model="category"
                type="text"
                name="category"
                label="Category"
                validation="required|length:1,60"
                maxlength="60"
            />
            <FormKit
                v-model="description"
                type="textarea"
                rows="4"
                name="description"
                label="Description"
                validation="required|length:1,5000"
                maxlength="5000"
            />
            <FormKit
                v-model="tech"
                type="text"
                label="Technologies"
                name="technologies"
                help="Separate up to 16 technologies with commas."
            />
            <div class="grid gap-x-4 md:grid-cols-2">
                <FormKit
                    v-model="url"
                    type="text"
                    name="project_url"
                    label="Project URL"
                    placeholder="https://"
                />
                <FormKit
                    v-model="github"
                    type="text"
                    name="github_url"
                    label="GitHub URL"
                    placeholder="https://"
                />
            </div>
            <FormKit
                v-model="files"
                type="file"
                label="Project image"
                name="image"
                accept="image/jpeg,image/png,image/webp"
                help="JPEG, PNG or WebP. Up to 2 MB and 4096 × 4096 px."
            />
            <img
                v-if="preview || (project?.image_url && !remove)"
                :src="preview || project?.image_url || undefined"
                class="mb-4 max-h-44 rounded-lg"
                alt="Image preview"
            />
            <FormKit
                v-if="project?.image_url && !files?.length"
                v-model="remove"
                type="checkbox"
                name="remove_image"
                label="Remove image"
            />
            <div class="flex flex-wrap gap-x-7">
                <FormKit
                    v-model="published"
                    type="checkbox"
                    name="is_published"
                    label="Published"
                />
                <FormKit
                    v-model="featured"
                    type="checkbox"
                    name="is_featured"
                    label="Featured"
                />
            </div>
            <ul
                v-if="errors.length"
                role="alert"
                class="mb-5 text-sm text-red-700 dark:text-red-300"
            >
                <li v-for="error in errors" :key="error">{{ error }}</li>
            </ul>
            <div class="flex flex-wrap gap-3">
                <button type="submit" class="cta" :disabled="busy">
                    {{
                        busy
                            ? 'Saving…'
                            : project
                              ? 'Save changes'
                              : 'Add Project'
                    }}
                </button>
                <button
                    class="cta outline-btn"
                    type="button"
                    :disabled="busy"
                    @click="emit('close')"
                >
                    Cancel
                </button>
            </div>
        </FormKit>
    </div>
</template>
