import { Group } from "@/types/group";
import { Author } from "@/types/author";
import { Attachment } from "@/types/attachment";
import { ReactionType } from "@/types/reaction";
import {Comment} from "@/types/comment";

export interface Post {
    id: string;
    body: string;
    created_at: string;
    author: Author;
    group?: Group | null;
    attachments?: Attachment[] | null;
    reactions?: PostReaction[] | null;
    comments?: Comment[] | null;
}

export interface CreatePostFormData {
    body: string;
    group_id: string | null;
    files: File[];
}

export interface InertiaFormLike<TForm extends Record<string, any>> {
    post: (url: string, options?: Record<string, any>) => void;
}

export interface UpdatePostPayload {
    body: string;
    files: File[];
    deleted_attachments: string[];
}

export interface PostReaction {
    type: ReactionType;
    count: number;
    reacted_by_current_user: boolean;
}
