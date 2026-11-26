<script setup lang="ts">
import { nextTick, ref, watch } from 'vue';

interface Props {
    expanded?: boolean;
    collapsedHeight?: number;
    duration?: number;
}

const props = withDefaults(defineProps<Props>(), {
    expanded: false,
    collapsedHeight: 96,
    duration: 300,
});

const contentRef = ref<HTMLElement | null>(null);
const maxHeightStyle = ref<string>(
    props.expanded ? 'none' : `${props.collapsedHeight}px`
);

async function animateTo(expand: boolean) {
    const el = contentRef.value;
    if (!el) return;

    await nextTick();

    const currentHeight = el.getBoundingClientRect().height;
    const targetHeight = expand ? el.scrollHeight : props.collapsedHeight;

    maxHeightStyle.value = `${currentHeight}px`;
    void el.offsetHeight;
    maxHeightStyle.value = `${targetHeight}px`;
}

watch(
    () => props.expanded,
    (isExpanded) => {
        void animateTo(isExpanded);
    }
);

watch(
    () => props.collapsedHeight,
    (nextCollapsed) => {
        if (!props.expanded) {
            maxHeightStyle.value = `${nextCollapsed}px`;
        }
    }
);
</script>

<template>
    <div
        ref="contentRef"
        class="relative overflow-hidden transition-[max-height] ease-out"
        :style="{
            maxHeight: maxHeightStyle,
            transitionDuration: `${duration}ms`,
        }"
    >
        <slot :expanded="expanded" />

        <div
            class="pointer-events-none absolute inset-x-0 bottom-0 h-8 bg-gradient-to-t from-white to-transparent transition-opacity duration-200"
            :class="expanded ? 'opacity-0' : 'opacity-100'"
        />
    </div>
</template>
