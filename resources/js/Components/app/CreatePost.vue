<script setup lang="ts">
import { ref } from 'vue';

const postCreating = ref<boolean>(false);
const body = ref<string>('');
const files = ref<File[]>([]);

function handleFilesChange(event: Event) {
    const target = event.target as HTMLInputElement;
    files.value = target.files ? Array.from(target.files) : [];
}
</script>

<template>
    <section class="p-4 bg-white rounded-lg border mb-3">
        <div
            v-if="!postCreating"
            role="button"
            tabindex="0"
            class="py-3 px-2 text-gray-400 border-2 border-gray-200 rounded cursor-pointer hover:border-gray-300 transition-colors"
            @click="postCreating = true"
            @keydown.enter.prevent="postCreating = true"
            @keydown.space.prevent="postCreating = true"
        >
            Click here to create new post
        </div>

        <div v-else class="space-y-3">
            <textarea
                v-model="body"
                rows="3"
                placeholder="What's on your mind?"
                class="w-full rounded border-2 border-gray-200 p-2 text-sm focus:border-indigo-500 focus:outline-none"
            />

            <div
                v-if="files.length"
                class="text-xs text-gray-500 space-y-1"
            >
                <div v-for="file in files" :key="file.name + file.size">
                    {{ file.name }}
                </div>
            </div>

            <div class="flex gap-2 justify-between items-center">
                <div class="flex gap-2">
                    <label
                        class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold
                        text-white shadow-sm hover:bg-indigo-500 cursor-pointer transition-colors"
                    >
                        Attach Files
                        <input
                            type="file"
                            multiple
                            class="hidden"
                            @change="handleFilesChange"
                        >
                    </label>

                    <button
                        type="button"
                        class="rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition-colors cursor-pointer"
                        @click="postCreating = false"
                    >
                        Cancel
                    </button>
                </div>

                <button
                    type="button"
                    class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold
                    text-white shadow-sm hover:bg-indigo-500 focus-visible:outline
                    focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 cursor-pointer"
                >
                    Submit
                </button>
            </div>
        </div>
    </section>
</template>
