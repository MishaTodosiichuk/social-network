<script setup lang="ts">
import {computed, nextTick, ref, watch} from "vue";
import AuthorSection from "@/Components/app/AuthorSection.vue";
import type {Author} from "@/types/author";
import type {Comment} from "@/types/comment";

const fallbackAuthor: Author = {
    id: "",
    name: "User",
    username: "",
    avatar_url: "",
};

const props = withDefaults(
    defineProps<{
        comment: Comment;
        depth?: number;
        isSubmitting?: boolean;
    }>(),
    {
        depth: 0,
        isSubmitting: false,
    },
);

const emit = defineEmits<{
    reply: [comment: Comment];
    update: [payload: { commentId: string; comment: string }];
    delete: [commentId: string];
}>();

const isNested = props.depth > 0;
const isEditing = ref<boolean>(false);
const draftText = ref<string>(props.comment.comment);
const editInput = ref<HTMLInputElement | null>(null);

const wasLocallyEdited = ref<boolean>(false);

const isEdited = computed<boolean>(() => {
    return Boolean(props.comment.is_edited) || wasLocallyEdited.value;
});

watch(
    () => props.comment.comment,
    (newText) => {
        if (!isEditing.value) {
            draftText.value = newText;
        }
    },
);

async function startEdit(): Promise<void> {
    draftText.value = props.comment.comment;
    isEditing.value = true;
    await nextTick();
    editInput.value?.focus();
}

function cancelEdit(): void {
    isEditing.value = false;
    draftText.value = props.comment.comment;
}

function submitEdit(): void {
    const trimmed = draftText.value.trim();
    if (!trimmed || props.isSubmitting) {
        return;
    }

    if (trimmed === props.comment.comment) {
        isEditing.value = false;
        return;
    }

    emit("update", {
        commentId: props.comment.id,
        comment: trimmed,
    });

    isEditing.value = false;
}
</script>

<template>
    <div
        :class="[
            'rounded-lg text-gray-800 space-y-1.5',
            isNested
                ? 'bg-white px-2.5 py-1.5 text-xs border border-gray-100 space-y-1'
                : 'bg-gray-50 px-3 py-2 text-sm',
        ]"
    >
        <div class="flex items-start justify-between gap-2">
            <AuthorSection
                class="flex-1 min-w-0"
                :author="comment.author ?? fallbackAuthor"
                :created-at="comment.created_at"
                :active-action-button="true"
                :can-edit="true"
                :can-delete="true"
                @edit="startEdit"
                @delete="emit('delete', comment.id)"
            />
        </div>

        <form
            v-if="isEditing"
            class="space-y-1.5 pt-0.5"
            @submit.prevent="submitEdit"
        >
            <input
                ref="editInput"
                v-model="draftText"
                type="text"
                :disabled="isSubmitting"
                :class="[
                    'w-full rounded-md border border-blue-400 bg-white px-2.5 py-1.5 text-gray-900 focus:border-blue-500 focus:outline-none',
                    isNested ? 'text-xs' : 'text-sm',
                ]"
                @keydown.esc.prevent="cancelEdit"
            />

            <div class="flex items-center justify-end gap-1.5">
                <button
                    type="button"
                    :disabled="isSubmitting"
                    class="rounded px-2.5 py-1 text-xs text-gray-600 hover:bg-gray-200 transition-colors cursor-pointer"
                    @click="cancelEdit"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    :disabled="!draftText.trim() || isSubmitting"
                    class="rounded bg-blue-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-blue-700 disabled:opacity-40 transition-colors cursor-pointer"
                >
                    Save
                </button>
            </div>
        </form>

        <p
            v-else
            :class="[isNested ? 'text-xs' : 'text-sm', 'text-gray-800 break-words']"
        >
            {{ comment.comment }}
            <span
                v-if="isEdited"
                class="ml-1 text-[11px] text-gray-400 italic select-none"
            >
                (edited)
            </span>
        </p>

        <div v-if="!isEditing" class="flex justify-end">
            <button
                type="button"
                class="text-xs text-gray-500 hover:text-blue-600 cursor-pointer"
                @click="emit('reply', comment)"
            >
                Reply
            </button>
        </div>

        <div
            v-if="comment.replies?.length"
            class="ml-3 pl-2.5 border-l-2 border-gray-200 space-y-1.5 pt-1"
        >
            <CommentNode
                v-for="reply in comment.replies"
                :key="reply.id"
                :comment="reply"
                :depth="depth + 1"
                :is-submitting="isSubmitting"
                @reply="emit('reply', $event)"
                @update="emit('update', $event)"
                @delete="emit('delete', $event)"
            />
        </div>
    </div>
</template>
