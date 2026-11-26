import {Group} from "@/enums/GroupType";
import {Author} from "@/enums/AuthorType";
import {Attachment} from "@/enums/AttachmentType";

export interface Post {
    id: number | string;
    author: Author;
    group: Group | null;
    attachments: Attachment[];
    body: string;
    created_at: string;
}
