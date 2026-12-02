<script setup lang="ts">
import { computed, onUnmounted, ref, watch } from "vue";
import { PostReaction } from "@/types/post";
import SvgIcon from "@/Components/app/SvgIcon.vue";
import axiosClient from "@/axios/axiosClient";
import {REACTION_CONFIGS, ReactionType} from "@/types/reaction";

interface Props {
    postId: string | number;
    reactions?: PostReaction[];
}

const props = withDefaults(defineProps<Props>(), {
    reactions: () => [],
});

const emit = defineEmits<{
    updated: [reactions: PostReaction[]];
}>();

const localReactions = ref<PostReaction[]>(cloneReactions(props.reactions));
const activeSendingType = ref<ReactionType | null>(null);
const animatingType = ref<ReactionType | null>(null);
let animationTimeout: ReturnType<typeof setTimeout> | null = null;

function cloneReactions(items?: PostReaction[]): PostReaction[] {
    return (items ?? []).map((item) => ({ ...item }));
}

watch(
    () => props.reactions,
    (nextReactions) => {
        localReactions.value = cloneReactions(nextReactions);
    },
);

onUnmounted(() => {
    if (animationTimeout !== null) {
        clearTimeout(animationTimeout);
    }
});

const reactionMap = computed(() => {
    const map = new Map<string, PostReaction>();
    for (const item of localReactions.value) {
        map.set(item.type, item);
    }
    return map;
});

function getCount(type: ReactionType): number {
    return reactionMap.value.get(type)?.count ?? 0;
}

function isReacted(type: ReactionType): boolean {
    return Boolean(reactionMap.value.get(type)?.reacted_by_current_user);
}

function triggerPopAnimation(type: ReactionType): void {
    if (animationTimeout !== null) {
        clearTimeout(animationTimeout);
    }
    animatingType.value = null;
    requestAnimationFrame(() => {
        animatingType.value = type;
        animationTimeout = setTimeout(() => {
            if (animatingType.value === type) {
                animatingType.value = null;
            }
        }, 360);
    });
}

async function toggleReaction(type: ReactionType): Promise<void> {
    if (activeSendingType.value !== null) {
        return;
    }

    activeSendingType.value = type;
    try {
        const { data } = await axiosClient.post(route("post.reaction", props.postId), {
            type,
        });

        if (Array.isArray(data?.reactions)) {
            localReactions.value = cloneReactions(data.reactions);
            emit("updated", cloneReactions(localReactions.value));

            if (isReacted(type)) {
                triggerPopAnimation(type);
            }
        }
    } finally {
        activeSendingType.value = null;
    }
}
</script>

<template>
    <div class="flex flex-wrap items-center gap-1.5 w-full">
        <button
            v-for="item in REACTION_CONFIGS"
            :key="item.type"
            type="button"
            :aria-label="item.label"
            :aria-pressed="isReacted(item.type)"
            :disabled="activeSendingType !== null"
            class="flex flex-1 min-w-[68px] items-center justify-center py-2 px-3 gap-1.5 rounded-lg transition-all duration-200 ease-out active:scale-95 cursor-pointer disabled:opacity-60"
            :class="[
                isReacted(item.type)
                    ? item.activeClass
                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                activeSendingType === item.type ? 'animate-pulse' : '',
            ]"
            @click="toggleReaction(item.type)"
        >
            <span
                class="inline-flex items-center justify-center transition-transform duration-200"
                :class="[
                    isReacted(item.type) ? 'scale-110' : 'scale-100',
                    animatingType === item.type ? 'reaction-pop' : '',
                ]"
            >
                <SvgIcon
                    :name="item.icon"
                    :size="1.35"
                    :class="isReacted(item.type) ? item.activeIconClass : 'text-gray-700'"
                />
            </span>

            <Transition name="reaction-count" mode="out-in">
                <span
                    v-if="getCount(item.type) > 0"
                    :key="getCount(item.type)"
                    class="text-xs font-semibold tabular-nums"
                >
                    {{ getCount(item.type) }}
                </span>
            </Transition>
        </button>
    </div>
</template>

<style scoped>
.reaction-pop {
    animation: reactionPop 0.36s cubic-bezier(0.22, 1, 0.36, 1);
}

@keyframes reactionPop {
    0% {
        transform: scale(0.85);
    }
    45% {
        transform: scale(1.32) rotate(-6deg);
    }
    75% {
        transform: scale(0.95) rotate(3deg);
    }
    100% {
        transform: scale(1.1) rotate(0deg);
    }
}

.reaction-count-enter-active,
.reaction-count-leave-active {
    transition: all 0.16s ease-out;
}

.reaction-count-enter-from {
    opacity: 0;
    transform: translateY(-4px) scale(0.9);
}

.reaction-count-leave-to {
    opacity: 0;
    transform: translateY(4px) scale(0.9);
}
</style>
