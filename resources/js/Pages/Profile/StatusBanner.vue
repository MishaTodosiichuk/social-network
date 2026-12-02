<script setup lang="ts">
import { computed, onBeforeUnmount, watch } from "vue";

export type BannerType = "warning" | "error" | "info" | "success";

const AUTO_DISMISS_MS = 5000;

const props = withDefaults(
    defineProps<{
        show?: boolean;
        type?: BannerType;
        title?: string | null;
        message?: string;
        error?: string | null;
        withActions?: boolean;
        closable?: boolean;
        saving?: boolean;
        saveText?: string;
        cancelText?: string;
        autoDismiss?: boolean;
    }>(),
    {
        show: false,
        type: "info",
        title: null,
        message: "",
        error: null,
        withActions: false,
        closable: true,
        saving: false,
        saveText: "Save",
        cancelText: "Cancel",
        autoDismiss: true,
    }
);

const emit = defineEmits<{
    save: [];
    cancel: [];
    close: [];
}>();

const activeType = computed<BannerType>(() => {
    return props.error ? "error" : props.type;
});

const isVisible = computed<boolean>(() => {
    return Boolean(props.show || props.error);
});

const resolvedTitle = computed<string>(() => {
    if (props.title) {
        return props.title;
    }

    switch (activeType.value) {
        case "error":
            return "Error";
        case "success":
            return "Success";
        case "warning":
            return "Warning";
        default:
            return "Info";
    }
});

const resolvedMessage = computed<string>(() => {
    return props.error ?? props.message;
});

const shouldShowActions = computed<boolean>(() => {
    return Boolean(props.withActions && props.show && !props.error);
});

const stylesByType = computed(() => {
    switch (activeType.value) {
        case "error":
            return {
                border: "border-[#fde2e2]",
                bg: "bg-[#fef0f0]",
                iconBg: "bg-[#f56c6c]/15 text-[#f56c6c]",
                title: "text-[#f56c6c]",
                desc: "text-[#c45656]",
                primaryBtn: "bg-[#f56c6c] hover:bg-[#e65c5c] text-white border-transparent",
                closeBtn: "text-[#c45656] hover:bg-[#f56c6c]/10",
            };
        case "success":
            return {
                border: "border-[#e1f3d8]",
                bg: "bg-[#f0f9eb]",
                iconBg: "bg-[#67c23a]/15 text-[#67c23a]",
                title: "text-[#529b2e]",
                desc: "text-[#67c23a]",
                primaryBtn: "bg-[#67c23a] hover:bg-[#5daf34] text-white border-transparent",
                closeBtn: "text-[#529b2e] hover:bg-[#67c23a]/10",
            };
        case "warning":
            return {
                border: "border-[#faecd8]",
                bg: "bg-[#fdf6ec]",
                iconBg: "bg-[#e6a23c]/15 text-[#e6a23c]",
                title: "text-[#cf9236]",
                desc: "text-[#b88230]",
                primaryBtn: "bg-[#409eff] hover:bg-[#337ecc] text-white border-transparent",
                closeBtn: "text-[#b88230] hover:bg-[#e6a23c]/10",
            };
        default:
            return {
                border: "border-[#d9ecff]",
                bg: "bg-[#ecf5ff]",
                iconBg: "bg-[#409eff]/15 text-[#409eff]",
                title: "text-[#337ecc]",
                desc: "text-[#409eff]",
                primaryBtn: "bg-[#409eff] hover:bg-[#337ecc] text-white border-transparent",
                closeBtn: "text-[#337ecc] hover:bg-[#409eff]/10",
            };
    }
});

let dismissTimer: ReturnType<typeof setTimeout> | null = null;

function clearDismissTimer(): void {
    if (dismissTimer !== null) {
        clearTimeout(dismissTimer);
        dismissTimer = null;
    }
}

function handleClose(): void {
    clearDismissTimer();
    emit("close");
}

watch(
    [isVisible, resolvedMessage, activeType, shouldShowActions, () => props.saving, () => props.autoDismiss],
    ([visible, , , hasActions, isSaving, autoDismissEnabled]) => {
        clearDismissTimer();

        if (!visible || !autoDismissEnabled || hasActions || isSaving) {
            return;
        }

        dismissTimer = setTimeout(() => {
            dismissTimer = null;
            emit("close");
        }, AUTO_DISMISS_MS);
    },
    { immediate: true }
);

onBeforeUnmount(() => {
    clearDismissTimer();
});
</script>

<template>
    <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="-translate-y-2 opacity-0"
        enter-to-class="translate-y-0 opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="translate-y-0 opacity-100"
        leave-to-class="-translate-y-2 opacity-0"
    >
        <div
            v-if="isVisible"
            role="status"
            aria-live="polite"
            :class="[
                'z-20 flex items-start justify-between gap-3 rounded-[4px] border px-4 py-3 shadow-[0_2px_12px_0_rgba(0,0,0,0.08)] backdrop-blur-xs',
                stylesByType.border,
                stylesByType.bg,
            ]"
        >
            <div class="flex items-start gap-3">
                <div
                    :class="[
                        'mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-xs font-bold',
                        stylesByType.iconBg,
                    ]"
                >
                    <span v-if="activeType === 'error'">!</span>
                    <span v-else-if="activeType === 'success'">✓</span>
                    <span v-else-if="activeType === 'warning'">!</span>
                    <span v-else>i</span>
                </div>

                <div class="leading-snug">
                    <p :class="['text-[13px] font-semibold', stylesByType.title]">
                        {{ resolvedTitle }}
                    </p>
                    <p
                        v-if="resolvedMessage"
                        :class="['mt-0.5 text-[12px]', stylesByType.desc]"
                    >
                        {{ resolvedMessage }}
                    </p>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <template v-if="shouldShowActions">
                    <button
                        type="button"
                        :disabled="saving"
                        class="h-[28px] rounded-[4px] border border-[#dcdfe6] bg-white px-3 text-[12px] font-medium text-[#606266] transition-colors hover:border-[#c6e2ff] hover:bg-[#ecf5ff] hover:text-[#409eff] disabled:cursor-not-allowed disabled:opacity-50 cursor-pointer"
                        @click="emit('cancel')"
                    >
                        {{ cancelText }}
                    </button>
                    <button
                        type="button"
                        :disabled="saving"
                        :class="[
                            'h-[28px] rounded-[4px] border px-3 text-[12px] font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50 cursor-pointer',
                            stylesByType.primaryBtn,
                        ]"
                        @click="emit('save')"
                    >
                        {{ saving ? "Saving..." : saveText }}
                    </button>
                </template>

                <button
                    v-if="closable && !shouldShowActions"
                    type="button"
                    aria-label="Close notification"
                    :class="[
                        'flex h-6 w-6 items-center justify-center rounded-[4px] text-sm leading-none transition-colors cursor-pointer',
                        stylesByType.closeBtn,
                    ]"
                    @click="handleClose"
                >
                    ×
                </button>
            </div>
        </div>
    </Transition>
</template>
