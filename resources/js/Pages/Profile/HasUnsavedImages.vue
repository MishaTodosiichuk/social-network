<script setup lang="ts">
defineProps<{
    show: boolean;
    saving?: boolean;
    message?: string;
}>();

const emit = defineEmits<{
    save: [];
    cancel: [];
}>();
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
            v-if="show"
            class="fixed top-18 right-4 z-30 flex w-full max-w-sm items-center justify-between gap-3 rounded-[4px] border border-[#faecd8] bg-[#fdf6ec] px-4 py-3 shadow-[0_2px_12px_0_rgba(0,0,0,0.08)]"
        >
            <div class="leading-snug">
                <p class="text-[13px] font-semibold text-[#cf9236]">
                    Unsaved changes
                </p>
                <p class="mt-0.5 text-[12px] text-[#b88230]">
                    {{ message ?? 'You have selected new profile images.' }}
                </p>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <button
                    type="button"
                    :disabled="saving"
                    class="h-[28px] rounded-[4px] border border-[#dcdfe6] bg-white px-3 text-[12px] font-medium text-[#606266] transition-colors hover:border-[#c6e2ff] hover:bg-[#ecf5ff] hover:text-[#409eff] disabled:cursor-not-allowed disabled:opacity-50 cursor-pointer"
                    @click="emit('cancel')"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    :disabled="saving"
                    class="h-[28px] rounded-[4px] border border-transparent bg-[#409eff] px-3 text-[12px] font-medium text-white transition-colors hover:bg-[#337ecc] disabled:cursor-not-allowed disabled:opacity-50 cursor-pointer"
                    @click="emit('save')"
                >
                    {{ saving ? 'Saving...' : 'Save' }}
                </button>
            </div>
        </div>
    </Transition>
</template>
