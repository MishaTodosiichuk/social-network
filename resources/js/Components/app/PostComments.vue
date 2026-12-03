<script setup lang="ts">
import { ref } from "vue";
import CommentNode from "@/Components/app/CommentNode.vue";
import type { Comment, CreateCommentPayload, UpdateCommentPayload } from "@/types/comment";

const props = withDefaults(
    defineProps<{
        postId: string;
        comments?: Comment[];
        isSubmitting?: boolean;
    }>(),
    {
        comments: () => [],
        isSubmitting: false,
    },
);

const emit = defineEmits<{
    create: [payload: CreateCommentPayload];
    update: [payload: UpdateCommentPayload];
    delete: [commentId: string];
}>();

const commentText = ref<string>("");
const replyingTo = ref<Comment | null>(null);
const commentInput = ref<HTMLInputElement | null>(null);

function startReply(comment: Comment): void {
    replyingTo.value = comment;
    commentInput.value?.focus();
}

function cancelReply(): void {
    replyingTo.value = null;
}

function handleSubmit(): void {
    const trimmed = commentText.value.trim();
    if (!trimmed || props.isSubmitting) {
        return;
    }

    emit("create", {
        postId: props.postId,
        comment: trimmed,
        parentId: replyingTo.value?.id ?? null,
    });

    commentText.value = "";
    replyingTo.value = null;
}

function handleCommentUpdate(payload: { commentId: string; comment: string }): void {
    emit("update", {
        commentId: payload.commentId,
        comment: payload.comment,
    });
}
</script>

<template>
    <section class="mt-3 pt-3 border-t border-gray-100 space-y-3">
        <form class="space-y-2" @submit.prevent="handleSubmit">
            <div
                v-if="replyingTo"
                class="flex items-center justify-between rounded bg-blue-50 px-2.5 py-1 text-xs text-blue-700"
            >
                <span>
                    Replying to <strong>{{ replyingTo.author?.name ?? "User" }}</strong>
                </span>
                <button
                    type="button"
                    class="hover:underline cursor-pointer"
                    @click="cancelReply"
                >
                    Cancel
                </button>
            </div>

            <div class="flex items-start gap-2">
                <input
                    ref="commentInput"
                    v-model="commentText"
                    type="text"
                    placeholder="Write a comment..."
                    class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-800 placeholder-gray-400 focus:border-blue-500 focus:bg-white focus:outline-none"
                    :disabled="isSubmitting"
                />

                <button
                    type="submit"
                    :disabled="!commentText.trim() || isSubmitting"
                    class="rounded-lg bg-blue-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-40 transition-colors cursor-pointer shrink-0"
                >
                    {{ isSubmitting ? "Sending..." : "Send" }}
                </button>
            </div>
        </form>

        <div v-if="comments.length" class="space-y-2">
            <CommentNode
                v-for="comment in comments"
                :key="comment.id"
                :comment="comment"
                :depth="0"
                :is-submitting="isSubmitting"
                @reply="startReply"
                @update="handleCommentUpdate"
                @delete="emit('delete', $event)"
            />
        </div>

        <p v-else class="text-xs text-gray-400">
            No comments yet. Be the first to comment.
        </p>
    </section>
</template>
