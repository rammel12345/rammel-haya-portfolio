<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ArrowUpRight } from '@lucide/vue';
import { ref } from 'vue';
const form = useForm({ name: '', email: '', message: '' });
const sent = ref(false);
function send() {
    sent.value = false;
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => {
            sent.value = true;
            form.reset();
        },
    });
}
</script>
<template>
    <div class="about-grid items-start!">
        <div>
            <h2>Get in touch</h2>
            <p
                class="mt-5 max-w-xs text-lg leading-relaxed text-muted-foreground"
            >
                Have a question about a project or want to work together?
            </p>
        </div>
        <form
            class="contact min-w-0"
            novalidate
            @submit.prevent="send"
            @input="sent = false"
        >
            <label
                >Name<input
                    v-model="form.name"
                    autocomplete="name"
                    required
                    maxlength="100"
                /><small v-if="form.errors.name" role="alert">{{
                    form.errors.name
                }}</small></label
            >
            <label
                >Email address<input
                    v-model="form.email"
                    autocomplete="email"
                    type="email"
                    required
                    maxlength="254"
                /><small v-if="form.errors.email" role="alert">{{
                    form.errors.email
                }}</small></label
            >
            <label
                >Message<textarea
                    v-model="form.message"
                    rows="5"
                    required
                    maxlength="5000"
                /><small v-if="form.errors.message" role="alert">{{
                    form.errors.message
                }}</small></label
            >
            <button class="cta" :disabled="form.processing">
                {{ form.processing ? 'Sending…' : 'Send message' }}
                <ArrowUpRight :size="17" />
            </button>
            <p v-if="sent" class="mt-4 text-sm" role="status">
                Thanks, your message is in my inbox.
            </p>
        </form>
    </div>
</template>
