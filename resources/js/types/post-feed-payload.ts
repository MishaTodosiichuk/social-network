import {Post} from "@/types/post";

export interface PostFeedPayload {
    items: Post[];
    next_cursor: string | null;
    has_more: boolean;
}
