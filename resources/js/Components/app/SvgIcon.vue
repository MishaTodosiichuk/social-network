<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    name: string;
    size?: number | string;
    color?: string;
}

const props = withDefaults(defineProps<Props>(), {
    size: 1.5,
    color: 'currentColor',
});

const symbolId = computed(() => `#icon-${props.name}`);

const iconSize = computed(() => {
    const raw = String(props.size).trim();
    const numeric = Number(raw);
    const value = raw !== '' && Number.isFinite(numeric) ? `${numeric}rem` : raw;

    return {
        width: value,
        height: value,
    };
});
</script>

<template>
    <svg
        :style="[iconSize, { color: props.color }]"
        aria-hidden="true"
        class="shrink-0"
    >
        <use :href="symbolId" />
    </svg>
</template>
