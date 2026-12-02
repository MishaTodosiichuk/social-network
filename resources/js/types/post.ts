import {Group} from "@/types/group";
import {Author} from "@/types/author";
import {Attachment} from "@/types/attachment";

export interface Post {
    id: string;
    body: string;
    created_at: string;
    author: Author;
    group?: Group | null;
    attachments?: Attachment[] | null;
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
}
