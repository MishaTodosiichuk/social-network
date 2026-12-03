<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, watch } from "vue";
import PostItem from "@/Components/app/PostItem.vue";
import PostEditModal from "@/Components/Modal/PostEditModal.vue";
import ImageLightboxModal from "@/Components/app/ImageLightboxModal.vue";

import { fetchPostsByCursor } from "@/api/post";
import type { Attachment, OpenLightboxPayload } from "@/types/attachment";
import type { Post } from "@/types/post";
import type { PostFeedPayload } from "@/types/post-feed-payload";
import { usePostFeedMutations } from "@/сomposable/usePostFeedMutations";
import { useCommentMutations } from "@/сomposable/useCommentMutations";
import ConfirmDeleteModal from "@/Components/Modal/ConfirmDeleteModal.vue";

type PendingDeletion =
    | { type: "post"; post: Post }
    | { type: "comment"; postId: string; commentId: string }
    | null;

const props = defineProps<{
    feed: PostFeedPayload;
}>();

function deduplicatePosts(items: Post[]): Post[] {
    const seen = new Set<string | number>();
    return items.filter((item, index) => {
        const key = item.id ?? `idx-${index}`;
        if (seen.has(key)) {
            return false;
        }
        seen.add(key);
        return true;
    });
}

const posts = ref<Post[]>(deduplicatePosts(props.feed.items));
const nextCursor = ref<string | null>(props.feed.next_cursor);
const hasMore = ref<boolean>(props.feed.has_more);
const isLoadingMore = ref<boolean>(false);

const {
    editingPost,
    isEditModalOpen,
    openEditModal,
    closeEditModal,
    syncEditingPost,
    handlePostSaved,
    handleDeletePost,
} = usePostFeedMutations(posts);

const {
    submittingPostIds,
    mutatingCommentIds,
    handleCommentCreated,
    handleCommentUpdated,
    handleCommentDeleted,
} = useCommentMutations(posts);

const pendingDeletion = ref<PendingDeletion>(null);

const isConfirmDeleting = computed<boolean>(() => {
    if (!pendingDeletion.value) {
        return false;
    }

    if (pendingDeletion.value.type === "comment") {
        return mutatingCommentIds.value.has(pendingDeletion.value.commentId);
    }

    return false;
});

function requestPostDelete(post: Post): void {
    pendingDeletion.value = { type: "post", post };
}

function requestCommentDelete(payload: { postId: string; commentId: string }): void {
    pendingDeletion.value = {
        type: "comment",
        postId: payload.postId,
        commentId: payload.commentId,
    };
}

function closeDeleteModal(): void {
    if (isConfirmDeleting.value) {
        return;
    }

    pendingDeletion.value = null;
}

function confirmDeletion(): void {
    const target = pendingDeletion.value;
    if (!target) {
        return;
    }

    if (target.type === "post") {
        handleDeletePost(target.post);
    } else {
        handleCommentDeleted({
            postId: target.postId,
            commentId: target.commentId,
        });
    }

    pendingDeletion.value = null;
}

const lightboxOpen = ref<boolean>(false);
const lightboxIndex = ref<number>(0);
const lightboxImages = ref<Attachment[]>([]);

const scrollContainer = ref<HTMLElement | null>(null);
const loadMoreTrigger = ref<HTMLElement | null>(null);

watch(
    () => props.feed,
    (newFeed) => {
        if (!isLoadingMore.value) {
            const uniqueItems = deduplicatePosts(newFeed.items);
            posts.value = uniqueItems;
            syncEditingPost(uniqueItems);
        } else {
            const existingIds = new Set(posts.value.map((item) => item.id));
            const uniqueNewItems = newFeed.items.filter((item) => !existingIds.has(item.id));
            posts.value = [...posts.value, ...uniqueNewItems];
        }

        nextCursor.value = newFeed.next_cursor;
        hasMore.value = newFeed.has_more;
        isLoadingMore.value = false;
    },
);

function handleOpenLightbox(payload: OpenLightboxPayload): void {
    if (!payload.images.length) {
        return;
    }

    lightboxImages.value = payload.images;
    lightboxIndex.value = Math.max(0, Math.min(payload.index, payload.images.length - 1));
    lightboxOpen.value = true;
}

function loadMore(): void {
    if (!hasMore.value || !nextCursor.value || isLoadingMore.value) {
        return;
    }

    isLoadingMore.value = true;

    fetchPostsByCursor(nextCursor.value, {
        onError: () => {
            isLoadingMore.value = false;
        },
        onCancel: () => {
            isLoadingMore.value = false;
        },
    });
}

let observer: IntersectionObserver | null = null;

onMounted(() => {
    if (!scrollContainer.value || !loadMoreTrigger.value) {
        return;
    }

    observer = new IntersectionObserver(
        (entries) => {
            if (entries[0]?.isIntersecting) {
                loadMore();
            }
        },
        {
            root: scrollContainer.value,
            rootMargin: "250px",
        },
    );

    observer.observe(loadMoreTrigger.value);
});

onBeforeUnmount(() => {
    observer?.disconnect();
});
</script>

<template>
    <section
        ref="scrollContainer"
        class="flex-1 min-h-0 overflow-y-auto pr-1"
    >
        <PostEditModal
            v-if="editingPost"
            v-model="isEditModalOpen"
            :post="editingPost"
            @saved="handlePostSaved"
            @close="closeEditModal"
        />

        <ImageLightboxModal
            v-model="lightboxOpen"
            v-model:initial-index="lightboxIndex"
            :images="lightboxImages"
        />

        <ConfirmDeleteModal
            :show="pendingDeletion !== null"
            :title="pendingDeletion?.type === 'post' ? 'Delete post?' : 'Delete comment?'"
            :message="
        pendingDeletion?.type === 'post'
            ? 'The post along with all attachments and comments will be deleted. Continue?'
            : 'The comment and all replies to it will be deleted. Continue?'
    "
            confirm-text="Delete"
            cancel-text="Cancel"
            :is-submitting="isConfirmDeleting"
            @close="closeDeleteModal"
            @confirm="confirmDeletion"
        />

        <PostItem
            v-for="(post, index) in posts"
            :key="post.id ?? `post-${index}`"
            :post="post"
            :is-submitting-comment="submittingPostIds.has(String(post.id))"
            @edit="openEditModal"
            @delete="requestPostDelete"
            @open-lightbox="handleOpenLightbox"
            @comment-created="handleCommentCreated"
            @comment-updated="handleCommentUpdated"
            @comment-deleted="requestCommentDelete"
        />

        <div
            ref="loadMoreTrigger"
            class="py-4 text-center text-sm text-gray-500"
        >
            <span v-if="isLoadingMore">Loading more posts...</span>
            <span v-else-if="!hasMore && posts.length > 0">You've reached the end.</span>
        </div>
    </section>
</template>
