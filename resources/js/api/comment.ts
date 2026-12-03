import { router } from "@inertiajs/vue3";
import {StoreCommentInput, UpdateCommentInput} from "@/types/comment";

export function createComment(
    payload: StoreCommentInput,
    options: {
        onSuccess?: () => void;
        onError?: (errors: Record<string, string>) => void;
        onFinish?: () => void;
    } = {},
): void {
    router.post(
        route("comment.store"),
        {
            post_id: payload.post_id,
            comment: payload.comment,
            parent_id: payload.parent_id ?? null,
        },
        {
            preserveScroll: true,
            onSuccess: () => options.onSuccess?.(),
            onError: (errors) => options.onError?.(errors),
            onFinish: () => options.onFinish?.(),
        },
    );
}

export function updateComment(
    commentUuid: string,
    payload: UpdateCommentInput,
    options: {
        onSuccess?: () => void;
        onError?: (errors: Record<string, string>) => void;
        onFinish?: () => void;
    } = {},
): void {
    router.patch(
        route("comment.update", { comment: commentUuid }),
        {
            comment: payload.comment,
        },
        {
            preserveScroll: true,
            onSuccess: () => options.onSuccess?.(),
            onError: (errors) => options.onError?.(errors),
            onFinish: () => options.onFinish?.(),
        },
    );
}

export function deleteComment(
    commentUuid: string,
    options: {
        onSuccess?: () => void;
        onError?: (errors: Record<string, string>) => void;
        onFinish?: () => void;
    } = {},
): void {
    router.delete(route("comment.destroy", { comment: commentUuid }), {
        preserveScroll: true,
        onSuccess: () => options.onSuccess?.(),
        onError: (errors) => options.onError?.(errors),
        onFinish: () => options.onFinish?.(),
    });
}
