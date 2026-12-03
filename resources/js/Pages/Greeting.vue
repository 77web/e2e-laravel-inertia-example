<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';

defineProps<{ greeting: string | null }>();

const form = useForm({ name: '' });

function submit() {
    form.post('/greeting');
}
</script>

<template>
    <main class="mx-auto mt-24 max-w-md px-4">
        <h1 class="mb-6 text-2xl font-semibold">Greeting</h1>

        <form class="flex gap-2" @submit.prevent="submit">
            <label for="name" class="sr-only">Name</label>
            <input
                id="name"
                v-model="form.name"
                type="text"
                placeholder="Your name"
                class="flex-1 rounded border border-gray-300 px-3 py-2"
            />
            <button
                type="submit"
                :disabled="form.processing"
                class="rounded bg-blue-600 px-4 py-2 text-white disabled:opacity-50"
            >
                Send
            </button>
        </form>
        <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">{{ form.errors.name }}</p>

        <p v-if="greeting" class="mt-6 text-xl" role="status">{{ greeting }}</p>
    </main>
</template>
