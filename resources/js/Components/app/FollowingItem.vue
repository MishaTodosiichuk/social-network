<script setup lang="ts">
import { Follower } from '@/enums/FollowerType';

interface Props {
    follower: Follower;
}

withDefaults(defineProps<Props>(), {
    follower: () => ({
        id: 0,
        image: 'https://placehold.co/200x200',
        title: '',
    }),
});
</script>

<template>
    <div class="flex items-center gap-2 py-2 px-3 rounded cursor-pointer hover:bg-gray-100 transition-colors">
        <img
            class="w-[32px] h-[32px] rounded-full object-cover shrink-0"
            :src="follower.image"
            :alt="follower.title || 'Follower avatar'"
        >
        <h3 class="text-sm font-medium text-gray-800 truncate">
            {{ follower.title }}
        </h3>
    </div>
</template>
