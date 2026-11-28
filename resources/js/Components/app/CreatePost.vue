<script setup lang="ts">
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { handleAutoResizeEvent } from '@/helpers/auto-resize';

const props = withDefaults(
    defineProps<{
        groupUuid?: string | null;
    }>(),
    {
        groupUuid: null,
    },
);

const postCreating = ref<boolean>(false);
const fileInputRef = ref<HTMLInputElement | null>(null);

const form = useForm<{
    body: string;
    group_id: string | null;
    files: File[];
}>({
    body: '',
    group_id: props.groupUuid,
    files: [],
});

function handleFilesChange(event: Event) {
    const target = event.target as HTMLInputElement;
    form.files = target.files ? Array.from(target.files) : [];
}

function resetForm() {
    form.reset();
    form.clearErrors();
    postCreating.value = false;

    if (fileInputRef.value) {
        fileInputRef.value.value = '';
    }
}

function submit() {
    form.group_id = props.groupUuid;

    form.post(route('post.store'), {
        preserveScroll: true,
        onSuccess: () => {
            resetForm();
        },
    });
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

        <form v-else class="space-y-3" @submit.prevent="submit">
            <textarea
                v-model="form.body"
                rows="3"
                placeholder="What's on your mind?"
                class="w-full rounded border-2 p-2 text-sm focus:outline-none transition-colors"
                :class="form.errors.body ? 'border-red-500 focus:border-red-500' : 'border-gray-200 focus:border-indigo-500'"
                @input="handleAutoResizeEvent"
            />

            <p v-if="form.errors.body" class="text-xs text-red-600">
                {{ form.errors.body }}
            </p>

            <div
                v-if="form.files.length"
                class="text-xs text-gray-500 space-y-1"
            >
                <div v-for="file in form.files" :key="file.name + file.size">
                    {{ file.name }}
                </div>
            </div>

            <p v-if="form.errors.files" class="text-xs text-red-600">
                {{ form.errors.files }}
            </p>

            <div class="flex gap-2 justify-between items-center">
                <div class="flex gap-2">
                    <label
                        class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold
                        text-white shadow-sm hover:bg-indigo-500 cursor-pointer transition-colors"
                    >
                        Attach Files
                        <input
                            ref="fileInputRef"
                            type="file"
                            multiple
                            class="hidden"
                            @change="handleFilesChange"
                        >
                    </label>

                    <button
                        type="button"
                        :disabled="form.processing"
                        class="rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 disabled:opacity-50 transition-colors cursor-pointer"
                        @click="resetForm"
                    >
                        Cancel
                    </button>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold
                    text-white shadow-sm hover:bg-indigo-500 disabled:opacity-50 focus-visible:outline
                    focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 cursor-pointer"
                >
                    {{ form.processing ? 'Submitting...' : 'Submit' }}
                </button>
            </div>
        </form>
    </section>
</template>
