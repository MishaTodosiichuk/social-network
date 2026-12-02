<script setup lang="ts">
import { computed } from "vue";
import { usePage } from "@inertiajs/vue3";
import { formatDate, formatTimeAgo } from "@/helpers/formatter-date";
import ActionMenuItem from "@/Components/app/ActionMenuItem.vue";
import ActionMenu from "@/Components/app/ActionMenu.vue";
import { Post } from "@/types/post";

interface Props {
    post: Post;
    activeActionButton?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    activeActionButton: true,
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
    }),
});

const emit = defineEmits<{
    edit: [];
    delete: [];
}>();

const page = usePage();

const isOwner = computed<boolean>(() => {
    const authUserId = page.props.auth?.user?.uuid;
    const authorId = props.post.author?.id;
    if (authUserId === undefined || authUserId === null || authorId === undefined || authorId === null) {
        return false;
    }

    return String(authUserId) === String(authorId);
});

const canShowActions = computed<boolean>(() => props.activeActionButton && isOwner.value);
</script>

<template>
    <header class="flex items-center gap-2 mb-3">
        <a href="#">
            <img
                class="w-[40px] h-[40px] rounded-full border-2 object-cover hover:border-blue-500 transition-all"
                :src="post.author.avatar_url"
                :alt="post.author.name"
            >
        </a>
        <div class="w-full flex justify-between items-center">
            <div class="flex flex-col gap-1">
                <h4 class="font-bold">
                    <a href="#" @click.prevent class="hover:underline">
                        {{ post.author.name }}
                    </a>
                    <template v-if="post.group">
                        <span class="mx-1 text-gray-400">&gt;</span>
                        <a href="#" @click.prevent class="hover:underline">
                            {{ post.group?.title }}
                        </a>
                    </template>
                </h4>
                <small
                    class="text-gray-400"
                    :title="formatDate(post.created_at)"
                >
                    {{ formatTimeAgo(post.created_at) }}
                </small>
            </div>
            <div v-if="canShowActions" class="text-right">
                <ActionMenu>
                    <ActionMenuItem
                        label="Edit"
                        icon="pencil"
                        @click="emit('edit')"
                    />
                    <ActionMenuItem
                        label="Delete"
                        icon="trash"
                        danger
                        @click="emit('delete')"
                    />
                </ActionMenu>
            </div>
        </div>
    </header>
</template>
