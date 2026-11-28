<script setup lang="ts">
import {Head} from '@inertiajs/vue3';
import GroupList from '@/Components/app/GroupList.vue';
import FollowingList from '@/Components/app/FollowingList.vue';
import CreatePost from '@/Components/app/CreatePost.vue';
import PostList from '@/Components/app/PostList.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {PostFeedPayload} from "@/types/post-feed-payload";

defineProps<{
    feed: PostFeedPayload;
}>();

const groups = [
    {
        id: 1,
        image: 'https://placehold.co/200x200',
        title: 'Laravel Developers',
        description: 'Lorem ipsum dolor sit amet, consectetur adipisicing elit.',
    },
    {
        id: 2,
        image: 'https://placehold.co/200x200',
        title: 'Vue.js Developers',
        description: 'Lorem ipsum dolor sit amet, consectetur adipisicing elit.',
    },
    {
        id: 3,
        image: 'https://placehold.co/200x200',
        title: 'Laravel Developers',
        description: 'Lorem ipsum dolor sit amet, consectetur adipisicing elit.',
    },
    {
        id: 4,
        image: 'https://placehold.co/200x200',
        title: 'Vue.js Developers',
        description: 'Lorem ipsum dolor sit amet, consectetur adipisicing elit.',
    },
    {
        id: 5,
        image: 'https://placehold.co/200x200',
        title: 'Laravel Developers',
        description: 'Lorem ipsum dolor sit amet, consectetur adipisicing elit.',
    },
    {
        id: 6,
        image: 'https://placehold.co/200x200',
        title: 'Vue.js Developers',
        description: 'Lorem ipsum dolor sit amet, consectetur adipisicing elit.',
    },
];

const followers = [
    {
        id: 1,
        image: 'https://placehold.co/200x200',
        title: 'John Doe',
    },
    {
        id: 2,
        image: 'https://placehold.co/200x200',
        title: 'Kkaby',
    },
    {
        id: 3,
        image: 'https://placehold.co/200x200',
        title: 'John Doe',
    },
    {
        id: 4,
        image: 'https://placehold.co/200x200',
        title: 'Kkaby',
    },
    {
        id: 5,
        image: 'https://placehold.co/200x200',
        title: 'John Doe',
    },
    {
        id: 6,
        image: 'https://placehold.co/200x200',
        title: 'Kkaby',
    },
    {
        id: 7,
        image: 'https://placehold.co/200x200',
        title: 'John Doe',
    },
    {
        id: 8,
        image: 'https://placehold.co/200x200',
        title: 'Kkaby',
    },
];
</script>

<template>
    <Head title="Social Media Network"/>
    <AuthenticatedLayout>
        <div class="lg:grid lg:grid-cols-12 flex flex-col gap-3 w-full p-4 lg:h-[calc(100vh-4rem)] lg:overflow-hidden">
            <div class="lg:col-span-3 lg:order-1 lg:h-[400px] overflow-hidden">
                <GroupList :groups="groups"/>
            </div>

            <div class="lg:col-span-3 lg:order-3 lg:h-[400px] overflow-hidden">
                <FollowingList :followers="followers"/>
            </div>

            <div class="lg:col-span-6 lg:order-2 flex flex-col min-w-0 min-h-0 lg:h-full">
                <CreatePost class="shrink-0"/>
                <PostList :feed="feed"/>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
