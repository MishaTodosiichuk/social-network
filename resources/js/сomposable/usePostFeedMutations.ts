import { ref, type Ref } from "vue";
import { deletePost, updatePost } from "@/api/post";
import type { Post } from "@/types/post";
import {EditPostSavedPayload} from "@/types/attachment";

export function usePostFeedMutations(posts: Ref<Post[]>) {
    const editingPost = ref<Post | null>(null);
    const isEditModalOpen = ref<boolean>(false);
    const deletingPostId = ref<string | null>(null);
    const submittingCommentPostIds = ref<Set<string>>(new Set());

    function openEditModal(post: Post): void {
        editingPost.value = post;
        isEditModalOpen.value = true;
    }

    function closeEditModal(): void {
        isEditModalOpen.value = false;
        editingPost.value = null;
    }

    function syncEditingPost(items: Post[]): void {
        if (!editingPost.value?.id) {
            return;
        }

        const refreshedPost = items.find((item) => item.id === editingPost.value?.id);
        if (refreshedPost) {
            editingPost.value = refreshedPost;
        }
    }

    function handlePostSaved(payload: EditPostSavedPayload): void {
        const currentPost = editingPost.value;
        if (!currentPost?.id) {
            return;
        }

        updatePost(
            currentPost.id,
            {
                body: payload.body,
                files: payload.files ?? [],
                deleted_attachments: payload.deletedAttachments ?? [],
            },
            {
                onSuccess: () => {
                    const target = posts.value.find((item) => item.id === currentPost.id);
                    if (target) {
                        target.body = payload.body;
                    }
                },
            },
        );
    }

    function handleDeletePost(post: Post): void {
        if (!post.id || deletingPostId.value === post.id) {
            return;
        }

        deletingPostId.value = post.id;

        deletePost(post.id, {
            onSuccess: () => {
                posts.value = posts.value.filter((item) => item.id !== post.id);
            },
            onFinish: () => {
                deletingPostId.value = null;
            },
        });
    }

    return {
        editingPost,
        isEditModalOpen,
        deletingPostId,
        submittingCommentPostIds,
        openEditModal,
        closeEditModal,
        syncEditingPost,
        handlePostSaved,
        handleDeletePost,
    };
}
