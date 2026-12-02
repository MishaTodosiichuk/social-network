<script setup lang="ts">
import { MenuItem } from "@headlessui/vue";
import SvgIcon from "@/Components/app/SvgIcon.vue";

defineProps<{
    label: string;
    icon: string;
    danger?: boolean;
}>();

const emit = defineEmits<{
    click: [];
}>();
</script>

<template>
    <MenuItem v-slot="{ active }">
        <button
            type="button"
            :class="[
                active
                    ? danger
                        ? 'bg-red-600 text-white'
                        : 'bg-blue-500 text-white'
                    : danger
                        ? 'text-red-600'
                        : 'text-gray-900',
                'group flex w-full items-center rounded-md px-2 py-2 text-sm transition-colors cursor-pointer',
            ]"
            @click="emit('click')"
        >
            <SvgIcon
                :name="icon"
                size="1"
                :class="[
                    'mr-2 h-5 w-5',
                    active
                        ? 'text-white'
                        : danger
                            ? 'text-red-500'
                            : 'text-blue-400',
                ]"
            />
            {{ label }}
        </button>
    </MenuItem>
</template>
