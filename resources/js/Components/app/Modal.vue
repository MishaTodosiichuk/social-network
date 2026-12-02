<script setup lang="ts">
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot,
} from "@headlessui/vue";

const props = withDefaults(
    defineProps<{
        modelValue?: boolean;
        title?: string;
        maxWidthClass?: string;
        closeable?: boolean;
    }>(),
    {
        modelValue: false,
        title: "",
        maxWidthClass: "max-w-md",
        closeable: true,
    }
);

const emit = defineEmits<{
    "update:modelValue": [value: boolean];
    close: [];
}>();

function closeModal() {
    if (!props.closeable) {
        return;
    }

    emit("update:modelValue", false);
    emit("close");
}
</script>

<template>
    <TransitionRoot appear :show="modelValue" as="template">
        <Dialog as="div" class="relative z-40" @close="closeModal">
            <TransitionChild
                as="template"
                enter="duration-200 ease-out"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="duration-150 ease-in"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/40" />
            </TransitionChild>

            <div class="fixed inset-0 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4 text-center">
                    <TransitionChild
                        as="template"
                        enter="duration-200 ease-out"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="duration-150 ease-in"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel
                            :class="[
                                'w-full transform overflow-hidden rounded-xl bg-white p-6 text-left align-middle shadow-xl transition-all',
                                maxWidthClass,
                            ]"
                        >
                            <DialogTitle
                                v-if="title || $slots.title"
                                as="h3"
                                class="text-lg font-semibold leading-6 text-gray-900"
                            >
                                <slot name="title">{{ title }}</slot>
                            </DialogTitle>

                            <div :class="title || $slots.title ? 'mt-3' : ''">
                                <slot />
                            </div>

                            <div v-if="$slots.footer" class="mt-6 flex justify-end gap-2">
                                <slot name="footer" :close="closeModal" />
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>
