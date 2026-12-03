<script setup lang="ts">
import { onBeforeUnmount, watch } from "vue";

const props = withDefaults(
    defineProps<{
        show: boolean;
        title?: string;
        message?: string;
        confirmText?: string;
        cancelText?: string;
        isSubmitting?: boolean;
    }>(),
    {
        title: "Delete?",
        message: "This action cannot be undone. Are you sure you want to continue??",
        confirmText: "Delete",
        cancelText: "Cancel",
        isSubmitting: false,
    },
);

const emit = defineEmits<{
    confirm: [];
    close: [];
}>();

function handleKeydown(event: KeyboardEvent): void {
    if (event.key === "Escape" && props.show && !props.isSubmitting) {
        emit("close");
    }
}

watch(
    () => props.show,
    (isOpen) => {
        if (isOpen) {
            document.addEventListener("keydown", handleKeydown);
            document.body.style.overflow = "hidden";
        } else {
            document.removeEventListener("keydown", handleKeydown);
            document.body.style.overflow = "";
        }
    },
);

onBeforeUnmount(() => {
    document.removeEventListener("keydown", handleKeydown);
    document.body.style.overflow = "";
});
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="show"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-xs"
                @click.self="!isSubmitting && emit('close')"
            >
                <Transition
                    appear
                    enter-active-class="transition duration-200 ease-out"
                    enter-from-class="opacity-0 scale-95 translate-y-2"
                    enter-to-class="opacity-100 scale-100 translate-y-0"
                    leave-active-class="transition duration-150 ease-in"
                    leave-from-class="opacity-100 scale-100 translate-y-0"
                    leave-to-class="opacity-0 scale-95 translate-y-2"
                >
                    <div
                        class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-gray-100"
                        role="dialog"
                        aria-modal="true"
                    >
                        <div class="flex items-start gap-4">
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-600"
                            >
                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.8"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"
                                    />
                                </svg>
                            </div>

                            <div class="flex-1 min-w-0">
                                <h3 class="text-base font-semibold text-gray-900">
                                    {{ title }}
                                </h3>
                                <p class="mt-1.5 text-sm text-gray-600 leading-relaxed">
                                    {{ message }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-end gap-2.5">
                            <button
                                type="button"
                                :disabled="isSubmitting"
                                class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 transition-colors cursor-pointer"
                                @click="emit('close')"
                            >
                                {{ cancelText }}
                            </button>

                            <button
                                type="button"
                                :disabled="isSubmitting"
                                class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50 transition-colors cursor-pointer"
                                @click="emit('confirm')"
                            >
                                <svg
                                    v-if="isSubmitting"
                                    class="h-4 w-4 animate-spin"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                >
                                    <circle
                                        class="opacity-25"
                                        cx="12"
                                        cy="12"
                                        r="10"
                                        stroke="currentColor"
                                        stroke-width="4"
                                    />
                                    <path
                                        class="opacity-75"
                                        fill="currentColor"
                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                                    />
                                </svg>
                                {{ confirmText }}
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>
