import { Author } from "@/types/author";

export interface Comment {
    id: string;
    comment: string;
    created_at: string;
    parent_id: string | null;
    is_edited?: boolean;
    author: Author;
    replies: Comment[];
}

export interface CreateCommentPayload {
    postId: string;
    comment: string;
    parentId: string | null;
}

export interface StoreCommentInput {
    post_id: string;
    comment: string;
    parent_id?: string | null;
}

export interface UpdateCommentPayload {
    commentId: string;
    comment: string;
}

export interface UpdateCommentInput {
    comment: string;
}

export interface DeleteCommentPayload {
    postId: string;
    commentId: string;
}
