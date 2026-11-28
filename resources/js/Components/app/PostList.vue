<script setup lang="ts">
import {onBeforeUnmount, onMounted, ref, watch} from "vue";
import {router} from "@inertiajs/vue3";
import PostItem from "@/Components/app/PostItem.vue";
import {Post} from "@/types/post";
import {PostFeedPayload} from "@/types/post-feed-payload";

const props = defineProps<{
    feed: PostFeedPayload;
}>();

const posts = ref<Post[]>([...props.feed.items]);
const nextCursor = ref<string | null>(props.feed.next_cursor);
const hasMore = ref<boolean>(props.feed.has_more);
const isLoadingMore = ref<boolean>(false);

const scrollContainer = ref<HTMLElement | null>(null);
const loadMoreTrigger = ref<HTMLElement | null>(null);

watch(
    () => props.feed,
    (newFeed) => {
        if (!isLoadingMore.value) {
            posts.value = [...newFeed.items];
        } else {
            const existingIds = new Set(posts.value.map((item) => item.id));
            const uniqueNewItems = newFeed.items.filter((item) => !existingIds.has(item.id));
            posts.value.push(...uniqueNewItems);
        }

        nextCursor.value = newFeed.next_cursor;
        hasMore.value = newFeed.has_more;
        isLoadingMore.value = false;
    },
);

function loadMore() {
    if (!hasMore.value || !nextCursor.value || isLoadingMore.value) {
        return;
    }

    isLoadingMore.value = true;

    router.get(
        window.location.pathname,
        {cursor: nextCursor.value},
        {
            only: ["feed"],
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onError: () => {
                isLoadingMore.value = false;
            },
            onCancel: () => {
                isLoadingMore.value = false;
            },
        },
    );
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
        <PostItem
            v-for="post in posts"
            :key="post.id"
            :post="post"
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
