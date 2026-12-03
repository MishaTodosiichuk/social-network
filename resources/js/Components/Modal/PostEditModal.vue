<script setup lang="ts">
import { computed, ref, watch } from "vue";
import Modal from "@/Components/app/Modal.vue";
import PostAttachmentsInput from "@/Components/app/PostAttachmentsInput.vue";
import AuthorSection from "@/Components/app/AuthorSection.vue";
import RichTextEditor from "@/Components/app/RichTextEditor.vue";
import { Post } from "@/types/post";
import FormActionButtons from "@/Components/app/FormActionButtons.vue";
import SvgIcon from "@/Components/app/SvgIcon.vue";
import {AttachmentEntry, EditPostSavedPayload, Attachment} from "@/types/attachment";

const props = defineProps<{
    modelValue: boolean;
    post: Post;
}>();

const emit = defineEmits<{
    "update:modelValue": [value: boolean];
    saved: [payload: EditPostSavedPayload];
}>();

const body = ref<string>(props.post.body ?? "");
const files = ref<File[]>([]);
const deletedAttachmentIds = ref<string[]>([]);
const hiddenFallbackKeys = ref<string[]>([]);

const attachmentEntries = computed<AttachmentEntry[]>(() => {
    const raw = (props.post as Post & { attachments?: Attachment[] }).attachments;
    if (!Array.isArray(raw)) {
        return [];
    }

    return raw.map((attachment, index) => {
        const rawId = attachment.id;
        const identifier = rawId !== undefined && rawId !== null && String(rawId).length > 0
            ? String(rawId)
            : null;
        const key = identifier ?? `idx-${index}`;

        return {
            key,
            identifier,
            raw: attachment,
        };
    });
});

const visibleEntries = computed(() =>
    attachmentEntries.value.filter((entry) => {
        if (entry.identifier) {
            return !deletedAttachmentIds.value.includes(entry.identifier);
        }
        return !hiddenFallbackKeys.value.includes(entry.key);
    }),
);

function isImageAttachment(attachment: Attachment): boolean {
    const mime = attachment.mime ?? "";
    const name = attachment.name ?? attachment.url ?? "";
    return mime.startsWith("image/") || /\.(jpe?g|png|gif|webp|avif|svg)$/i.test(name);
}

const visibleExistingImages = computed(() =>
    visibleEntries.value.filter((entry) => isImageAttachment(entry.raw)),
);

const visibleExistingFiles = computed(() =>
    visibleEntries.value.filter((entry) => !isImageAttachment(entry.raw)),
);

watch(
    () => [props.modelValue, props.post] as const,
    ([isOpen, currentPost]) => {
        if (isOpen) {
            body.value = currentPost.body ?? "";
            files.value = [];
            deletedAttachmentIds.value = [];
            hiddenFallbackKeys.value = [];
        }
    },
);

function removeExistingAttachment(entry: AttachmentEntry): void {
    if (entry.identifier) {
        if (!deletedAttachmentIds.value.includes(entry.identifier)) {
            deletedAttachmentIds.value = [...deletedAttachmentIds.value, entry.identifier];
        }
        return;
    }

    if (!hiddenFallbackKeys.value.includes(entry.key)) {
        hiddenFallbackKeys.value = [...hiddenFallbackKeys.value, entry.key];
    }
}

function submit(close: () => void): void {
    emit("saved", {
        body: body.value,
        files: files.value,
        deletedAttachments: deletedAttachmentIds.value,
    });
    close();
}
</script>

<template>
    <Modal
        :model-value="modelValue"
        title="Edit post"
        max-width-class="max-w-lg"
        @update:model-value="emit('update:modelValue', $event)"
    >
        <AuthorSection
            :author="post.author"
            :created-at="post.created_at"
            :group="post.group"
            :active-action-button="false"
        />

        <div class="mt-3">
            <RichTextEditor v-model="body" />
        </div>

        <div v-if="visibleEntries.length" class="mt-3 space-y-2">
            <p class="text-xs font-medium text-gray-600">
                Attached files
            </p>

            <div v-if="visibleExistingImages.length" class="grid grid-cols-2 gap-2">
                <div
                    v-for="entry in visibleExistingImages"
                    :key="entry.key"
                    class="relative overflow-hidden rounded-lg border border-gray-200 bg-gray-50 aspect-video"
                >
                    <img
                        v-if="entry.raw.url"
                        :src="entry.raw.url"
                        :alt="entry.raw.name ?? 'Attachment'"
                        class="h-full w-full object-cover"
                    >
                    <div
                        v-else
                        class="flex h-full w-full items-center justify-center px-2 text-xs text-gray-500"
                    >
                        {{ entry.raw.name ?? entry.key }}
                    </div>

                    <button
                        type="button"
                        aria-label="Remove existing image"
                        class="absolute top-1.5 right-1.5 flex h-6 w-6 items-center justify-center rounded-full bg-gray-900/70 text-white hover:bg-gray-900 transition-colors cursor-pointer"
                        @click="removeExistingAttachment(entry)"
                    >
                        <SvgIcon name="close" :size="1.25" />
                    </button>
                </div>
            </div>

            <div v-if="visibleExistingFiles.length" class="space-y-1.5">
                <div
                    v-for="entry in visibleExistingFiles"
                    :key="entry.key"
                    class="flex items-center justify-between gap-2 rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1.5 text-xs text-gray-700"
                >
                    <span class="truncate font-medium">
                        {{ entry.raw.name ?? entry.key }}
                    </span>

                    <button
                        type="button"
                        aria-label="Remove existing file"
                        class="flex h-5 w-5 shrink-0 items-center justify-center rounded text-gray-500 hover:bg-gray-200 hover:text-gray-800 transition-colors cursor-pointer"
                        @click="removeExistingAttachment(entry)"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path
                                d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"
                            />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <PostAttachmentsInput
                v-model="files"
                label="Add Files"
            />
        </div>

        <template #footer="{ close }">
            <FormActionButtons
                submit-type="button"
                @cancel="close"
                @submit="submit(close)"
            />
        </template>
    </Modal>
</template>
