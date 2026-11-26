<script setup lang="ts">

import PostItem from "@/Components/app/PostItem.vue";
import {Post} from "@/enums/PostType";

const posts: Post[] = [
    {
        id: 1,
        author: {
            id: '1',
            name: 'kkaby',
            avatar: 'https://placehold.co/200x200'
        },
        group: {
            id: 1,
            image: 'https://placehold.co/200x200',
            title: 'Laravel Developers',
            description: 'Lorem ipsum dolor sit amet, consectetur adipisicing elit.',
        },
        attachments: [
            {
                id: 1,
                name: 'image.png',
                url: 'https://placehold.co/400x400',
                mime: 'image/png'
            },
            {
                id: 2,
                name: 'image.png',
                url: 'https://placehold.co/400x400',
                mime: 'image/png'
            },
            {
                id: 3,
                name: 'doc.docx',
                url: '#',
                mime: 'application/msword'
            },
        ],
        body: '<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Lorem ipsum dolor sit amet, consectetur adipisicing elit.Lorem ipsum dolor sit amet, consectetur adipisicing elit.Lorem ipsum dolor sit amet, consectetur adipisicing elit.Lorem ipsum dolor sit amet, consectetur adipisicing elit.Lorem ipsum dolor sit amet, consectetur adipisicing elit.Lorem ipsum dolor sit amet, consectetur adipisicing elit.Lorem ipsum dolor sit amet, consectetur adipisicing elit.Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>',
        created_at: '2023-01-01 00:00:00',
    },
    {
        id: 2,
        author: {
            id: '1',
            name: 'kkaby',
            avatar: 'https://placehold.co/200x200'
        },
        group: null,
        attachments: [
            {
                id: 1,
                name: 'new image',
                url: 'https://placehold.co/400x400',
                mime: 'image/png'
            },
        ],
        body: '<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>',
        created_at: '2023-01-01 00:00:00',
    },
]
</script>

<template>
    <section class="flex-1 min-h-0 overflow-y-auto pr-1">
        <PostItem
            v-for="post in posts"
            :key="post.id"
            :post="post"
        />
    </section>
</template>
