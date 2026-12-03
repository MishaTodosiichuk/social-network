import { router } from "@inertiajs/vue3";
import {CreatePostFormData, InertiaFormLike, UpdatePostPayload} from "@/types/post";

export function createPost(
    form: InertiaFormLike<CreatePostFormData>,
    options?: {
        onSuccess?: () => void;
        onError?: (errors: Record<string, string>) => void;
        onFinish?: () => void;
    },
): void {
    form.post(route("post.store"), {
        preserveScroll: true,
        ...options,
    });
}

export function fetchPostsByCursor(
    cursor: string,
    options?: {
        url?: string;
        onSuccess?: () => void;
        onError?: () => void;
        onCancel?: () => void;
        onFinish?: () => void;
    },
): void {
    router.get(
        options?.url ?? window.location.pathname,
        { cursor },
        {
            only: ["feed"],
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onSuccess: options?.onSuccess,
            onError: options?.onError,
            onCancel: options?.onCancel,
            onFinish: options?.onFinish,
        },
    );
}

export function updatePost(
    postUuid: string,
    payload: UpdatePostPayload,
    options?: {
        onSuccess?: () => void;
        onError?: (errors: Record<string, string>) => void;
        onFinish?: () => void;
    },
): void {
    router.patch(
        route("post.update", { post: postUuid }),
        {
            body: payload.body,
            files: payload.files,
            deleted_attachments: payload.deleted_attachments,
        },
        {
            preserveScroll: true,
            ...options,
        },
    );
}

export function deletePost(
    postUuid: string,
    options?: {
        onSuccess?: () => void;
        onError?: () => void;
        onFinish?: () => void;
    },
): void {
    router.delete(route("post.destroy", { post: postUuid }), {
        preserveScroll: true,
        ...options,
    });
}
