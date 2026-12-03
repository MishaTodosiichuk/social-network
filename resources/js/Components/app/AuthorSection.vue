<script setup lang="ts">
import { computed } from "vue";
import { usePage } from "@inertiajs/vue3";
import { formatDate, formatTimeAgo } from "@/helpers/formatter-date";
import ActionMenuItem from "@/Components/app/ActionMenuItem.vue";
import ActionMenu from "@/Components/app/ActionMenu.vue";
import type { Author } from "@/types/author";
import {Group} from "@/types/group";

interface Props {
    author: Author;
    createdAt: string;
    group?: Group | null;
    activeActionButton?: boolean;
    canEdit?: boolean;
    canDelete?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    group: null,
    activeActionButton: true,
    canEdit: true,
    canDelete: true,
});

const emit = defineEmits<{
    edit: [];
    delete: [];
}>();

const page = usePage();

const isOwner = computed<boolean>(() => {
    const authUserUuid = page.props.auth?.user?.uuid;
    const authorId = props.author?.id;

    if (!authUserUuid || !authorId) {
        return false;
    }

    return String(authUserUuid) === String(authorId);
});

const canShowActions = computed<boolean>(
    () => props.activeActionButton && isOwner.value && (props.canEdit || props.canDelete),
);
</script>

<template>
    <header class="flex items-center gap-2">
        <a href="#" @click.prevent class="shrink-0">
            <img
                class="w-[40px] h-[40px] rounded-full border-2 object-cover hover:border-blue-500 transition-all"
                :src="author.avatar_url || '/images/default-avatar.png'"
                :alt="author.name"
            >
        </a>

        <div class="w-full flex justify-between items-center min-w-0">
            <div class="flex flex-col gap-0.5 min-w-0">
                <h4 class="font-bold text-sm truncate">
                    <a href="#" @click.prevent class="hover:underline">
                        {{ author.name }}
                    </a>
                    <template v-if="group">
                        <span class="mx-1 text-gray-400">&gt;</span>
                        <a href="#" @click.prevent class="hover:underline">
                            {{ group.title }}
                        </a>
                    </template>
                </h4>

                <small
                    v-if="createdAt"
                    class="text-gray-400 text-xs"
                    :title="formatDate(createdAt)"
                >
                    {{ formatTimeAgo(createdAt) }}
                </small>
            </div>

            <div v-if="canShowActions" class="text-right shrink-0">
                <ActionMenu>
                    <ActionMenuItem
                        v-if="canEdit"
                        label="Edit"
                        icon="pencil"
                        @click="emit('edit')"
                    />
                    <ActionMenuItem
                        v-if="canDelete"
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
