export interface Attachment {
    id: number;
    name?: string | null;
    mime?: string | null;
    url?: string | null;
    size?: number | null;
}

export interface AttachmentPreviewItem {
    file: File;
    key: string;
    isImage: boolean;
    previewUrl: string | null;
    sizeLabel: string;
}

export interface AttachmentEntry {
    key: string;
    identifier: string | null;
    raw: Attachment;
}

export interface EditPostSavedPayload {
    body: string;
    files: File[];
    deletedAttachments: string[];
}
