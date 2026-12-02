<script setup lang="ts">
import { computed, onBeforeUnmount, ref, watch } from "vue";
import SvgIcon from "@/Components/app/SvgIcon.vue";
import {AttachmentPreviewItem} from "@/types/attachment";

const DEFAULT_MAX_FILE_SIZE_BYTES = 20 * 1024 * 1024;

const props = withDefaults(
    defineProps<{
        label?: string;
        multiple?: boolean;
        accept?: string;
        error?: string;
        disabled?: boolean;
        maxFileSizeBytes?: number;
    }>(),
    {
        label: "Add Files",
        multiple: true,
        accept: undefined,
        error: undefined,
        disabled: false,
        maxFileSizeBytes: DEFAULT_MAX_FILE_SIZE_BYTES,
    },
);

const files = defineModel<File[]>({ default: () => [] });

console.log(files)
const fileInputRef = ref<HTMLInputElement | null>(null);
const localError = ref<string | null>(null);
const objectUrls = new Map<File, string>();

function isImageFile(file: File): boolean {
    return file.type.startsWith("image/") || /\.(jpe?g|png|gif|webp|avif|svg)$/i.test(file.name);
}

function formatFileSize(bytes: number): string {
    if (bytes < 1024) {
        return `${bytes} B`;
    }

    const kb = bytes / 1024;
    if (kb < 1024) {
        return `${kb.toFixed(1)} KB`;
    }

    return `${(kb / 1024).toFixed(1)} MB`;
}

function getOrCreateObjectUrl(file: File): string {
    const existing = objectUrls.get(file);
    if (existing) {
        return existing;
    }

    const url = URL.createObjectURL(file);
    objectUrls.set(file, url);

    return url;
}

function revokeUnusedUrls(currentFiles: File[]): void {
    const currentSet = new Set(currentFiles);

    for (const [file, url] of objectUrls.entries()) {
        if (!currentSet.has(file)) {
            URL.revokeObjectURL(url);
            objectUrls.delete(file);
        }
    }
}

watch(
    files,
    (nextFiles) => {
        revokeUnusedUrls(nextFiles);
    },
    { immediate: true },
);

watch(
    () => props.error,
    (nextServerError) => {
        if (nextServerError) {
            localError.value = null;
        }
    },
);

onBeforeUnmount(() => {
    for (const url of objectUrls.values()) {
        URL.revokeObjectURL(url);
    }
    objectUrls.clear();
});

const items = computed<AttachmentPreviewItem[]>(() =>
    files.value.map((file, index) => {
        const image = isImageFile(file);

        return {
            file,
            key: `${file.name}-${file.size}-${file.lastModified}-${index}`,
            isImage: image,
            previewUrl: image ? getOrCreateObjectUrl(file) : null,
            sizeLabel: formatFileSize(file.size),
        };
    }),
);

const imageItems = computed(() => items.value.filter((item) => item.isImage));
const otherFiles = computed(() => items.value.filter((item) => !item.isImage));
const displayError = computed(() => localError.value ?? props.error ?? null);

function syncNativeInputIfEmpty(nextFiles: File[]): void {
    if (nextFiles.length === 0 && fileInputRef.value) {
        fileInputRef.value.value = "";
    }
}

function handleChange(event: Event): void {
    const target = event.target as HTMLInputElement;
    const picked = target.files ? Array.from(target.files) : [];
    const candidates = props.multiple ? picked : picked.slice(0, 1);

    const validFiles: File[] = [];
    const rejectedFiles: File[] = [];

    for (const file of candidates) {
        if (file.size > props.maxFileSizeBytes) {
            rejectedFiles.push(file);
        } else {
            validFiles.push(file);
        }
    }

    if (rejectedFiles.length > 0) {
        const maxMb = (props.maxFileSizeBytes / (1024 * 1024)).toFixed(
            Number.isInteger(props.maxFileSizeBytes / (1024 * 1024)) ? 0 : 1,
        );
        const names = rejectedFiles.map((f) => f.name).join(", ");
        localError.value = `Файл(и) завеликий(і) (максимум ${maxMb} МБ): ${names}`;
    } else {
        localError.value = null;
    }

    if (validFiles.length > 0) {
        files.value = props.multiple ? [...files.value, ...validFiles] : validFiles;
    }

    if (fileInputRef.value) {
        fileInputRef.value.value = "";
    }
}

function removeFile(targetFile: File): void {
    const index = files.value.indexOf(targetFile);
    if (index === -1) {
        return;
    }

    const nextFiles = files.value.filter((_, idx) => idx !== index);
    files.value = nextFiles;
    syncNativeInputIfEmpty(nextFiles);

    if (nextFiles.length === 0) {
        localError.value = null;
    }
}

function clear(): void {
    files.value = [];
    localError.value = null;
    syncNativeInputIfEmpty([]);
}

defineExpose({
    clear,
});
</script>

<template>
    <div class="space-y-2.5">
        <label
            class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors"
            :class="disabled ? 'opacity-50 pointer-events-none' : 'cursor-pointer'"
        >
            <SvgIcon name="clip" :size="1" />
            {{ label }}
            <input
                ref="fileInputRef"
                type="file"
                :multiple="multiple"
                :accept="accept"
                :disabled="disabled"
                class="hidden"
                @change="handleChange"
            >
        </label>

        <div v-if="imageItems.length" class="grid grid-cols-2 gap-2">
            <div
                v-for="item in imageItems"
                :key="item.key"
                class="relative group overflow-hidden rounded-lg border border-gray-200 bg-gray-50 aspect-video"
            >
                <img
                    :src="item.previewUrl!"
                    :alt="item.file.name"
                    class="h-full w-full object-cover"
                >

                <button
                    type="button"
                    aria-label="Remove image"
                    :disabled="disabled"
                    class="absolute top-1.5 right-1.5 flex h-6 w-6 items-center justify-center rounded-full bg-gray-900/70 text-white hover:bg-gray-900 disabled:opacity-50 transition-colors cursor-pointer"
                    @click="removeFile(item.file)"
                >
                    <SvgIcon name="close" :size="1.25" />
                </button>
            </div>
        </div>

        <div v-if="otherFiles.length" class="space-y-1.5">
            <div
                v-for="item in otherFiles"
                :key="item.key"
                class="flex items-center justify-between gap-2 rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1.5 text-xs text-gray-700"
            >
                <div class="min-w-0 flex items-center gap-2">
                    <span class="truncate font-medium">{{ item.file.name }}</span>
                    <span class="shrink-0 text-gray-400">{{ item.sizeLabel }}</span>
                </div>

                <button
                    type="button"
                    aria-label="Remove file"
                    :disabled="disabled"
                    class="flex h-5 w-5 shrink-0 items-center justify-center rounded text-gray-500 hover:bg-gray-200 hover:text-gray-800 disabled:opacity-50 transition-colors cursor-pointer"
                    @click="removeFile(item.file)"
                >
                    <SvgIcon name="close" :size="1.25" />
                </button>
            </div>
        </div>

        <p v-if="displayError" class="text-xs text-red-600">
            {{ displayError }}
        </p>
    </div>
</template>
