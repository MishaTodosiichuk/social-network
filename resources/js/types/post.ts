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
