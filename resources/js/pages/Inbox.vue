<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { MailOpen } from '@lucide/vue';
import { ref } from 'vue';
defineOptions({
    layout: { breadcrumbs: [{ title: 'Inbox', href: '/admin/inbox' }] },
});
interface Summary {
    id: number;
    name: string;
    created_at: string;
    is_read: boolean;
}
interface Message extends Summary {
    email: string;
    message: string;
    read_at: string | null;
}
defineProps<{ messages: Summary[]; current: Message | null; unread: number }>();
const busy = ref(false);
function read(id: number) {
    busy.value = true;
    router.patch(
        '/admin/inbox/' + id + '/read',
        {},
        {
            onFinish: () => {
                busy.value = false;
            },
        },
    );
}
</script>
<template>
    <Head title="Inbox" />
    <main class="admin-panel">
        <div class="admin-heading">
            <div>
                <h1>Inbox</h1>
                <p>{{ unread }} unread · {{ messages.length }} total</p>
            </div>
        </div>
        <div
            v-if="messages.length"
            class="grid items-start gap-6 lg:grid-cols-[32%_1fr]"
        >
            <div
                class="divide-y overflow-hidden rounded-xl border lg:max-h-[65vh] lg:overflow-y-auto"
            >
                <Link
                    v-for="item in messages"
                    :key="item.id"
                    class="block p-4 wrap-anywhere hover:bg-muted"
                    :class="{ 'bg-muted': current?.id === item.id }"
                    :href="'/admin/inbox/' + item.id"
                >
                    <strong class="text-sm">{{ item.name }}</strong>
                    <div class="mt-1 text-xs text-muted-foreground">
                        {{ item.is_read ? 'Read' : '● Unread' }} ·
                        {{ new Date(item.created_at).toLocaleDateString() }}
                    </div>
                </Link>
            </div>
            <article
                v-if="current"
                class="order-first min-w-0 rounded-xl border p-6 wrap-anywhere lg:order-last"
            >
                <h2 class="text-2xl font-semibold tracking-tight">
                    {{ current.name }}
                </h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ current.email }}
                </p>
                <p class="mt-2 text-sm text-muted-foreground">
                    {{ new Date(current.created_at).toLocaleString() }}
                </p>
                <p class="my-8 whitespace-pre-wrap">{{ current.message }}</p>
                <button
                    v-if="!current.is_read"
                    class="cta"
                    :disabled="busy"
                    @click="read(current.id)"
                >
                    <MailOpen :size="16" />Mark as read
                </button>
                <p v-else class="text-sm text-muted-foreground">
                    Read
                    {{
                        current.read_at
                            ? new Date(current.read_at).toLocaleString()
                            : ''
                    }}
                </p>
            </article>
            <p v-else class="empty">Choose a message to read it here.</p>
        </div>
        <p v-else class="empty">
            Your inbox is empty. Messages from the contact form will appear
            here.
        </p>
    </main>
</template>
