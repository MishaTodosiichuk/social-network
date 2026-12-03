import { ref, type Ref } from "vue";
import {
    createComment,
    deleteComment,
    updateComment,
} from "@/api/comment";
import type { Post } from "@/types/post";
import type {
    Comment,
    CreateCommentPayload,
    DeleteCommentPayload,
    UpdateCommentPayload,
} from "@/types/comment";

function updateCommentInTree(
    items: Comment[] | undefined,
    commentId: string,
    newText: string,
): Comment[] {
    if (!items?.length) {
        return [];
    }

    return items.map((item) => {
        const updatedReplies = updateCommentInTree(item.replies, commentId, newText);

        if (item.id === commentId) {
            return {
                ...item,
                comment: newText,
                is_edited: true,
                replies: updatedReplies,
            };
        }

        return {
            ...item,
            replies: updatedReplies,
        };
    });
}

function removeCommentFromTree(
    items: Comment[] | undefined,
    commentId: string,
): Comment[] {
    if (!items?.length) {
        return [];
    }

    return items
        .filter((item) => item.id !== commentId)
        .map((item) => ({
            ...item,
            replies: removeCommentFromTree(item.replies, commentId),
        }));
}

export function useCommentMutations(posts: Ref<Post[]>) {
    const submittingPostIds = ref<Set<string>>(new Set());
    const mutatingCommentIds = ref<Set<string>>(new Set());

    function setPostSubmitting(postId: string, active: boolean): void {
        const next = new Set(submittingPostIds.value);
        if (active) {
            next.add(postId);
        } else {
            next.delete(postId);
        }
        submittingPostIds.value = next;
    }

    function setCommentMutating(commentId: string, active: boolean): void {
        const next = new Set(mutatingCommentIds.value);
        if (active) {
            next.add(commentId);
        } else {
            next.delete(commentId);
        }
        mutatingCommentIds.value = next;
    }

    function handleCommentCreated(payload: CreateCommentPayload): void {
        const postId = String(payload.postId);
        if (!postId || submittingPostIds.value.has(postId)) {
            return;
        }

        setPostSubmitting(postId, true);

        createComment(
            {
                post_id: postId,
                comment: payload.comment,
                parent_id: payload.parentId ?? null,
            },
            {
                onFinish: () => {
                    setPostSubmitting(postId, false);
                },
            },
        );
    }

    function handleCommentUpdated(payload: UpdateCommentPayload): void {
        const { commentId, comment } = payload;
        const trimmed = comment.trim();
        if (!commentId || !trimmed || mutatingCommentIds.value.has(commentId)) {
            return;
        }

        const previousPosts = posts.value.map((post) => ({
            ...post,
            comments: post.comments ? [...post.comments] : [],
        }));

        posts.value = posts.value.map((post) => ({
            ...post,
            comments: updateCommentInTree(post.comments ?? [], commentId, trimmed),
        }));

        setCommentMutating(commentId, true);

        updateComment(
            commentId,
            { comment: trimmed },
            {
                onError: () => {
                    posts.value = previousPosts;
                },
                onFinish: () => {
                    setCommentMutating(commentId, false);
                },
            },
        );
    }

    function handleCommentDeleted(payload: DeleteCommentPayload): void {
        const { postId, commentId } = payload;
        if (!commentId || mutatingCommentIds.value.has(commentId)) {
            return;
        }

        const previousPosts = posts.value.map((post) => ({
            ...post,
            comments: post.comments ? [...post.comments] : [],
        }));

        posts.value = posts.value.map((post) => {
            if (postId && String(post.id) !== String(postId)) {
                return post;
            }

            return {
                ...post,
                comments: removeCommentFromTree(post.comments ?? [], commentId),
            };
        });

        setCommentMutating(commentId, true);

        deleteComment(commentId, {
            onError: () => {
                posts.value = previousPosts;
            },
            onFinish: () => {
                setCommentMutating(commentId, false);
            },
        });
    }

    return {
        submittingPostIds,
        mutatingCommentIds,
        handleCommentCreated,
        handleCommentUpdated,
        handleCommentDeleted,
    };
}
