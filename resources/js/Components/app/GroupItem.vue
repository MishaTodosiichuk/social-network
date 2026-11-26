<script setup lang="ts">
import { Group } from '@/enums/GroupType';

interface Props {
    group: Group;
}

withDefaults(defineProps<Props>(), {
    group: () => ({
        id: 0,
        image: 'https://placehold.co/200x200',
        title: '',
        description: '',
    }),
});
</script>

<template>
    <div class="flex items-start gap-3 py-2 px-3 rounded cursor-pointer hover:bg-gray-100 transition-colors">
        <img
            class="w-[32px] h-[32px] rounded-full object-cover shrink-0"
            :src="group.image"
            :alt="group.title || 'Group image'"
        >
        <div class="min-w-0 flex-1">
            <h3 class="text-sm font-semibold text-gray-800 truncate">
                {{ group.title }}
            </h3>
            <p
                v-if="group.description"
                class="text-xs text-gray-500 line-clamp-2 mt-0.5"
            >
                {{ group.description }}
            </p>
        </div>
    </div>
</template>
