<script setup lang="ts">
import { computed, ref } from "vue";
import { Disclosure, DisclosureButton } from "@headlessui/vue";
import { Post, PostReaction } from "@/types/post";
import {Comment, CreateCommentPayload, DeleteCommentPayload, UpdateCommentPayload} from "@/types/comment";
import SvgIcon from "@/Components/app/SvgIcon.vue";
import ExpandableHeight from "@/Components/app/ExpandableHeight.vue";
import AuthorSection from "@/Components/app/AuthorSection.vue";
import { downloadFile } from "@/helpers/download";
import { Attachment } from "@/types/attachment";
import PostReactions from "@/Components/app/PostReactions.vue";
import PostComments from "@/Components/app/PostComments.vue";

const MAX_VISIBLE_IMAGES = 2;

interface Props {
    post: Post;
}

const props = withDefaults(defineProps<Props>(), {
    post: () => ({
        id: "",
        body: "",
        created_at: "",
        author: {
            id: "",
            name: "",
            username: "",
            avatar_url: "",
        },
        group: null,
        attachments: [],
        reactions: [],
        comments: [],
    }),
});

const emit = defineEmits<{
    edit: [post: Post];
    delete: [post: Post];
    reactionsUpdated: [payload: { postId: string | number; reactions: PostReaction[] }];
    openLightbox: [payload: { images: Attachment[]; index: number }];
    commentCreated: [payload: CreateCommentPayload];
    commentUpdated: [payload: UpdateCommentPayload];
    commentDeleted: [payload: DeleteCommentPayload];
}>();

const downloadingKey = ref<string | null>(null);
const showAllImages = ref<boolean>(false);
const openComments = ref<boolean>(false);

function isImageAttachment(mime?: string, name?: string, url?: string): boolean {
    const safeMime = mime ?? "";
    const targetName = name ?? url ?? "";
    return safeMime.startsWith("image/") || /\.(jpe?g|png|gif|webp|avif|svg)$/i.test(targetName);
}

const imageAttachments = computed(() =>
    (props.post.attachments ?? []).filter((attachment) =>
        isImageAttachment(attachment.mime, attachment.name, attachment.url),
    ),
);

const fileAttachments = computed(() =>
    (props.post.attachments ?? []).filter(
        (attachment) => !isImageAttachment(attachment.mime, attachment.name, attachment.url),
    ),
);

const hasExtraImages = computed(() => imageAttachments.value.length > MAX_VISIBLE_IMAGES);
const remainingImagesCount = computed(() =>
    Math.max(0, imageAttachments.value.length - MAX_VISIBLE_IMAGES),
);

const initialImages = computed(() => imageAttachments.value.slice(0, MAX_VISIBLE_IMAGES));
const extraImages = computed(() => imageAttachments.value.slice(MAX_VISIBLE_IMAGES));

const totalCommentsCount = computed(() => {
    const countReplies = (items: Comment[] = []): number =>
        items.reduce(
            (sum, item) => sum + 1 + countReplies(item.replies ?? []),
            0,
        );

    return countReplies(props.post.comments ?? []);
});

function getAttachmentKey(attachment: Attachment, index: number): string {
    return attachment.id ? String(attachment.id) : `${attachment.name ?? "file"}-${index}`;
}

function openLightbox(index: number): void {
    emit("openLightbox", {
        images: imageAttachments.value,
        index,
    });
}

function handleImageCardClick(index: number): void {
    const isCollapsedOverflowCard =
        !showAllImages.value &&
        hasExtraImages.value &&
        index === MAX_VISIBLE_IMAGES - 1;

    if (isCollapsedOverflowCard) {
        showAllImages.value = true;
        return;
    }

    openLightbox(index);
}

async function handleDownload(attachment: Attachment, index: number): Promise<void> {
    if (!attachment?.url) {
        return;
    }

    const key = getAttachmentKey(attachment, index);
    if (downloadingKey.value === key) {
        return;
    }

    downloadingKey.value = key;
    try {
        await downloadFile(attachment);
    } finally {
        if (downloadingKey.value === key) {
            downloadingKey.value = null;
        }
    }
}

function handleReactionsUpdated(updatedReactions: PostReaction[]): void {
    emit("reactionsUpdated", {
        postId: props.post.id,
        reactions: updatedReactions,
    });
}

function handleCommentCreate(payload: CreateCommentPayload): void {
    emit("commentCreated", payload);
}
function handleCommentUpdate(payload: UpdateCommentPayload): void {
    emit("commentUpdated", payload);
}

function handleDelete(commentId: string): void {
    emit("commentDeleted", {
        postId: props.post.id,
        commentId,
    });
}
</script>

<template>
    <article class="bg-white rounded p-4 shadow mb-3">
        <AuthorSection
            class="mb-3"
            :author="post.author"
            :created-at="post.created_at"
            :group="post.group"
            :active-action-button="true"
            @edit="emit('edit', props.post)"
            @delete="emit('delete', props.post)"
        />

        <section class="mb-3">
            <div
                v-if="(post.body ?? '').length <= 200"
                class="ck-content-output"
                v-html="post.body ?? ''"
            />

            <Disclosure v-else v-slot="{ open }">
                <ExpandableHeight
                    :expanded="open"
                    :collapsed-height="96"
                >
                    <div
                        class="ck-content-output"
                        v-html="post.body ?? ''"
                    />
                </ExpandableHeight>

                <div class="flex justify-end mt-1">
                    <DisclosureButton
                        type="button"
                        class="text-blue-500 hover:underline text-sm cursor-pointer"
                    >
                        {{ open ? "Read less" : "Read More" }}
                    </DisclosureButton>
                </div>
            </Disclosure>
        </section>

        <section
            v-if="imageAttachments.length || fileAttachments.length"
            class="mb-3 space-y-2"
        >
            <div v-if="imageAttachments.length" class="space-y-1.5">
                <div class="grid grid-cols-2 gap-2">
                    <div
                        v-for="(attachment, index) in initialImages"
                        :key="getAttachmentKey(attachment, index)"
                        role="button"
                        tabindex="0"
                        class="relative group overflow-hidden rounded-lg border border-gray-200 bg-gray-50 aspect-video cursor-pointer"
                        @click="handleImageCardClick(index)"
                        @keydown.enter.prevent="handleImageCardClick(index)"
                        @keydown.space.prevent="handleImageCardClick(index)"
                    >
                        <img
                            v-if="attachment.url"
                            :src="attachment.url"
                            :alt="attachment.name ?? 'Image'"
                            class="h-full w-full object-cover"
                        >
                        <div
                            v-else
                            class="flex h-full w-full items-center justify-center px-2 text-xs text-gray-500"
                        >
                            {{ attachment.name }}
                        </div>

                        <div
                            v-if="!showAllImages && hasExtraImages && index === MAX_VISIBLE_IMAGES - 1"
                            class="absolute inset-0 flex items-center justify-center bg-gray-900/65 text-lg font-semibold text-white"
                        >
                            +{{ remainingImagesCount }}
                        </div>

                        <button
                            type="button"
                            aria-label="Download image"
                            :disabled="!attachment.url || downloadingKey === getAttachmentKey(attachment, index)"
                            class="opacity-0 group-hover:opacity-100 disabled:opacity-40 absolute top-1.5 right-1.5 flex h-7 w-7 items-center justify-center rounded-full bg-gray-900/70 text-white hover:bg-gray-900 transition-all cursor-pointer z-10"
                            @click.stop="handleDownload(attachment, index)"
                        >
                            <SvgIcon
                                name="download"
                                :size="1.1"
                                class="text-white"
                            />
                        </button>
                    </div>
                </div>

                <ExpandableHeight
                    v-if="hasExtraImages"
                    :expanded="showAllImages"
                    :collapsed-height="0"
                >
                    <div class="grid grid-cols-2 gap-2 pt-1.5">
                        <div
                            v-for="(attachment, idx) in extraImages"
                            :key="getAttachmentKey(attachment, MAX_VISIBLE_IMAGES + idx)"
                            role="button"
                            tabindex="0"
                            class="relative group overflow-hidden rounded-lg border border-gray-200 bg-gray-50 aspect-video cursor-pointer"
                            @click="openLightbox(MAX_VISIBLE_IMAGES + idx)"
                            @keydown.enter.prevent="openLightbox(MAX_VISIBLE_IMAGES + idx)"
                            @keydown.space.prevent="openLightbox(MAX_VISIBLE_IMAGES + idx)"
                        >
                            <img
                                v-if="attachment.url"
                                :src="attachment.url"
                                :alt="attachment.name ?? 'Image'"
                                class="h-full w-full object-cover"
                            >
                            <div
                                v-else
                                class="flex h-full w-full items-center justify-center px-2 text-xs text-gray-500"
                            >
                                {{ attachment.name }}
                            </div>

                            <button
                                type="button"
                                aria-label="Download image"
                                :disabled="!attachment.url || downloadingKey === getAttachmentKey(attachment, MAX_VISIBLE_IMAGES + idx)"
                                class="opacity-0 group-hover:opacity-100 disabled:opacity-40 absolute top-1.5 right-1.5 flex h-7 w-7 items-center justify-center rounded-full bg-gray-900/70 text-white hover:bg-gray-900 transition-all cursor-pointer z-10"
                                @click.stop="handleDownload(attachment, MAX_VISIBLE_IMAGES + idx)"
                            >
                                <SvgIcon
                                    name="download"
                                    :size="1.1"
                                    class="text-white"
                                />
                            </button>
                        </div>
                    </div>
                </ExpandableHeight>

                <div v-if="hasExtraImages" class="flex justify-end">
                    <button
                        type="button"
                        class="text-blue-500 hover:underline text-sm cursor-pointer"
                        @click="showAllImages = !showAllImages"
                    >
                        {{ showAllImages ? "Show less" : `Show more (+${remainingImagesCount})` }}
                    </button>
                </div>
            </div>

            <div v-if="fileAttachments.length" class="space-y-1.5">
                <div
                    v-for="(attachment, index) in fileAttachments"
                    :key="getAttachmentKey(attachment, index)"
                    class="flex items-center justify-between gap-2 rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1.5 text-xs text-gray-700"
                >
                    <div class="min-w-0 flex items-center gap-2">
                        <SvgIcon
                            name="fileIcon"
                            :size="1.15"
                            class="shrink-0 text-gray-500"
                        />
                        <span class="truncate font-medium">
                            {{ attachment.name }}
                        </span>
                    </div>

                    <button
                        type="button"
                        aria-label="Download file"
                        :disabled="!attachment.url || downloadingKey === getAttachmentKey(attachment, index)"
                        class="flex h-6 w-6 shrink-0 items-center justify-center rounded text-gray-500 hover:bg-gray-200 hover:text-gray-800 disabled:opacity-40 transition-colors cursor-pointer"
                        @click="handleDownload(attachment, index)"
                    >
                        <SvgIcon
                            name="download"
                            :size="1.1"
                        />
                    </button>
                </div>
            </div>
        </section>

        <footer class="flex items-center gap-2">
            <PostReactions
                :post-id="post.id"
                :reactions="post.reactions ?? []"
                @updated="handleReactionsUpdated"
            />

            <button
                type="button"
                class="flex items-center justify-center py-2 px-4 gap-1 bg-gray-100 hover:bg-gray-200 rounded-lg transition-all cursor-pointer shrink-0"
                aria-label="Comment"
                :aria-expanded="openComments"
                @click="openComments = !openComments"
            >
                <SvgIcon name="comment" :size="1.5" />
                <span
                    v-if="totalCommentsCount > 0"
                    class="text-xs font-semibold tabular-nums text-gray-700"
                >
                    {{ totalCommentsCount }}
                </span>
            </button>
        </footer>

        <PostComments
            v-if="openComments"
            :post-id="post.id"
            :comments="post.comments ?? []"
            @create="handleCommentCreate"
            @update="handleCommentUpdate"
            @delete="handleDelete"
        />
    </article>
</template>
