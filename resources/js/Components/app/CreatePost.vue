<script setup lang="ts">
import { ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import { createPost } from "@/api/post";
import PostAttachmentsInput from "@/Components/app/PostAttachmentsInput.vue";
import RichTextEditor from "@/Components/app/RichTextEditor.vue";
import { CreatePostFormData } from "@/types/post";
import FormActionButtons from "@/Components/app/FormActionButtons.vue";

const props = withDefaults(
    defineProps<{
        groupUuid?: string | null;
    }>(),
    {
        groupUuid: null,
    },
);

const postCreating = ref<boolean>(false);
const attachmentsRef = ref<InstanceType<typeof PostAttachmentsInput> | null>(null);

const form = useForm<CreatePostFormData>({
    body: "",
    group_id: props.groupUuid,
    files: [],
});

function resetForm(): void {
    form.reset();
    form.clearErrors();
    postCreating.value = false;
    attachmentsRef.value?.clear();
}

function submit(): void {
    form.group_id = props.groupUuid;

    createPost(form, {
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
            <div
                class="rounded transition-colors"
                :class="form.errors.body ? 'ring-1 ring-red-500 rounded-md' : ''"
            >
                <RichTextEditor v-model="form.body" />
            </div>

            <p v-if="form.errors.body" class="text-xs text-red-600">
                {{ form.errors.body }}
            </p>

            <div class="flex gap-2 justify-between items-start">
                <PostAttachmentsInput
                    ref="attachmentsRef"
                    v-model="form.files"
                    :error="form.errors.files"
                    :disabled="form.processing"
                />
                <FormActionButtons
                    submit-type="submit"
                    :loading="form.processing"
                    @cancel="resetForm"
                />
            </div>
        </form>
    </section>
</template>
