<script setup lang="ts">
import { computed, onBeforeUnmount, watch } from "vue";
import SvgIcon from "@/Components/app/SvgIcon.vue";
import { downloadFile } from "@/helpers/download";
import {Attachment} from "@/types/attachment";

const props = withDefaults(
    defineProps<{
        modelValue: boolean;
        images: Attachment[];
        initialIndex?: number;
    }>(),
    {
        initialIndex: 0,
    },
);

const emit = defineEmits<{
    "update:modelValue": [value: boolean];
    "update:initialIndex": [index: number];
}>();

const currentIndex = defineModel<number>("initialIndex", { default: 0 });

const safeIndex = computed(() => {
    if (!props.images.length) {
        return 0;
    }
    return Math.min(Math.max(currentIndex.value, 0), props.images.length - 1);
});

const currentImage = computed(() => props.images[safeIndex.value] ?? null);
const hasMultiple = computed(() => props.images.length > 1);

function close(): void {
    emit("update:modelValue", false);
}

function prev(): void {
    if (!hasMultiple.value) {
        return;
    }
    currentIndex.value = (safeIndex.value - 1 + props.images.length) % props.images.length;
}

function next(): void {
    if (!hasMultiple.value) {
        return;
    }
    currentIndex.value = (safeIndex.value + 1) % props.images.length;
}

async function handleDownloadCurrent(): Promise<void> {
    if (!currentImage.value?.url) {
        return;
    }
    await downloadFile(currentImage.value);
}

function handleKeydown(event: KeyboardEvent): void {
    if (!props.modelValue) {
        return;
    }

    if (event.key === "Escape") {
        close();
    } else if (event.key === "ArrowLeft") {
        prev();
    } else if (event.key === "ArrowRight") {
        next();
    }
}

watch(
    () => props.modelValue,
    (isOpen) => {
        if (isOpen) {
            window.addEventListener("keydown", handleKeydown);
        } else {
            window.removeEventListener("keydown", handleKeydown);
        }
    },
    { immediate: true },
);

onBeforeUnmount(() => {
    window.removeEventListener("keydown", handleKeydown);
});
</script>

<template>
    <Teleport to="body">
        <div
            v-if="modelValue && currentImage"
            class="fixed inset-0 z-50 flex flex-col bg-black/90 text-white select-none"
            role="dialog"
            aria-modal="true"
            :aria-label="currentImage.name ?? 'Image preview'"
            @click.self="close"
        >
            <div class="flex items-center justify-between gap-4 px-4 py-3 bg-black/40">
                <div class="min-w-0 flex items-center gap-3 text-sm">
                    <span v-if="hasMultiple" class="shrink-0 rounded bg-white/15 px-2 py-0.5 text-xs font-medium">
                        {{ safeIndex + 1 }} / {{ images.length }}
                    </span>
                    <span class="truncate text-gray-200">
                        {{ currentImage.name ?? "Image" }}
                    </span>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button
                        v-if="currentImage.url"
                        type="button"
                        aria-label="Download image"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition-colors cursor-pointer"
                        @click="handleDownloadCurrent"
                    >
                        <SvgIcon name="download" :size="1.2" class="text-white" />
                    </button>

                    <button
                        type="button"
                        aria-label="Close fullscreen preview"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition-colors cursor-pointer"
                        @click="close"
                    >
                        <SvgIcon name="close" :size="1.2" class="text-white" />
                    </button>
                </div>
            </div>

            <div
                class="relative flex-1 min-h-0 flex items-center justify-center p-4"
                @click.self="close"
            >
                <button
                    v-if="hasMultiple"
                    type="button"
                    aria-label="Previous image"
                    class="absolute left-3 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-black/60 hover:bg-black/80 text-white transition-colors cursor-pointer"
                    @click.stop="prev"
                >
                    &lsaquo;
                </button>

                <img
                    v-if="currentImage.url"
                    :src="currentImage.url"
                    :alt="currentImage.name ?? 'Image preview'"
                    class="max-h-full max-w-full object-contain rounded"
                >
                <div v-else class="text-sm text-gray-400">
                    {{ currentImage.name ?? "Preview unavailable" }}
                </div>

                <button
                    v-if="hasMultiple"
                    type="button"
                    aria-label="Next image"
                    class="absolute right-3 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-black/60 hover:bg-black/80 text-white transition-colors cursor-pointer"
                    @click.stop="next"
                >
                    &rsaquo;
                </button>
            </div>
        </div>
    </Teleport>
</template>
