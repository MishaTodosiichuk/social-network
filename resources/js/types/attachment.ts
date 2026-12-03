export interface Attachment {
    id: number;
    name: string;
    mime: string;
    url: string;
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
export interface OpenLightboxPayload {
    images: Attachment[];
    index: number;
}
