<script setup lang="ts">
import SvgIcon from "@/Components/app/SvgIcon.vue";

const props = withDefaults(
    defineProps<{
        cancelLabel?: string;
        submitLabel?: string;
        submittingLabel?: string;
        disabled?: boolean;
        loading?: boolean;
        submitType?: "button" | "submit";
    }>(),
    {
        cancelLabel: "Cancel",
        submitLabel: "Save",
        submittingLabel: "Saving...",
        disabled: false,
        loading: false,
        submitType: "button",
    },
);

const emit = defineEmits<{
    cancel: [];
    submit: [];
}>();

function handleSubmitClick(): void {
    if (props.submitType !== "submit") {
        emit("submit");
    }
}
</script>

<template>
    <div class="flex gap-2 items-start">
        <button
            type="button"
            :disabled="disabled || loading"
            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 cursor-pointer"
            @click="emit('cancel')"
        >
            <span class="flex items-center gap-2">
                <SvgIcon name="close" :size="1" />
                {{ cancelLabel }}
            </span>
        </button>
        <button
            :type="submitType"
            :disabled="disabled || loading"
            class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 disabled:opacity-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 cursor-pointer"
            @click="handleSubmitClick"
        >
            <span class="flex items-center gap-2">
                <SvgIcon name="bookmark" :size="1" />
                {{ loading ? submittingLabel : submitLabel }}
            </span>
        </button>
    </div>
</template>
