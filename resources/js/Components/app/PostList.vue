<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref, watch } from "vue";
import PostItem from "@/Components/app/PostItem.vue";
import PostEditModal from "@/Components/Modal/PostEditModal.vue";
import { Post } from "@/types/post";
import { PostFeedPayload } from "@/types/post-feed-payload";
import { deletePost, fetchPostsByCursor, updatePost } from "@/api/post";

interface SavedPostPayload {
    body: string;
    files?: File[];
    deletedAttachments?: string[];
}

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

const editingPost = ref<Post | null>(null);
const isEditModalOpen = ref<boolean>(false);
const deletingPostId = ref<string | null>(null);

const scrollContainer = ref<HTMLElement | null>(null);
const loadMoreTrigger = ref<HTMLElement | null>(null);

watch(
    () => props.feed,
    (newFeed) => {
        if (!isLoadingMore.value) {
            const uniqueItems = deduplicatePosts(newFeed.items);
            posts.value = uniqueItems;

            if (editingPost.value?.id !== undefined) {
                const refreshedPost = uniqueItems.find((item) => item.id === editingPost.value?.id);
                if (refreshedPost) {
                    editingPost.value = refreshedPost;
                }
            }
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

function openEditModal(post: Post) {
    editingPost.value = post;
    isEditModalOpen.value = true;
}

function handleEditModalClosed() {
    editingPost.value = null;
}

function handleDeletePost(post: Post) {
    if (!post.id || deletingPostId.value === post.id) {
        return;
    }

    deletingPostId.value = post.id;

    deletePost(post.id, {
        onSuccess: () => {
            posts.value = posts.value.filter((item) => item.id !== post.id);
        },
        onFinish: () => {
            deletingPostId.value = null;
        },
    });
}

function handlePostSaved(payload: SavedPostPayload) {
    const currentPost = editingPost.value;
    if (!currentPost?.id) {
        return;
    }

    updatePost(
        currentPost.id,
        {
            body: payload.body,
            files: payload.files ?? [],
            deleted_attachments: payload.deletedAttachments ?? [],
        },
        {
            onSuccess: () => {
                const target = posts.value.find((item) => item.id === currentPost.id);
                if (target) {
                    target.body = payload.body;
                }
            },
        },
    );
}

function loadMore() {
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
            @close="handleEditModalClosed"
        />

        <PostItem
            v-for="(post, index) in posts"
            :key="post.id ?? `post-${index}`"
            :post="post"
            @edit="openEditModal"
            @delete="handleDeletePost"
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
