<script setup lang="ts">
import { Menu, MenuButton, MenuItems } from "@headlessui/vue";
import SvgIcon from "@/Components/app/SvgIcon.vue";

withDefaults(
    defineProps<{
        buttonIcon?: string;
        menuWidthClass?: string;
    }>(),
    {
        buttonIcon: "dots",
        menuWidthClass: "w-32",
    }
);
</script>

<template>
    <Menu as="div" class="relative inline-block text-left">
        <div>
            <MenuButton
                type="button"
                class="w-8 h-8 rounded-full hover:bg-black/10 flex items-center justify-center transition-all cursor-pointer"
            >
                <SvgIcon
                    :name="buttonIcon"
                    size="1.5"
                />
            </MenuButton>
        </div>

        <transition
            enter-active-class="transition duration-100 ease-out"
            enter-from-class="transform scale-95 opacity-0"
            enter-to-class="transform scale-100 opacity-100"
            leave-active-class="transition duration-75 ease-in"
            leave-from-class="transform scale-100 opacity-100"
            leave-to-class="transform scale-95 opacity-0"
        >
            <MenuItems
                :class="[
                    'absolute right-0 mt-2 origin-top-right divide-y divide-gray-100 rounded-md bg-white shadow-lg ring-1 ring-black/5 focus:outline-none z-10',
                    menuWidthClass,
                ]"
            >
                <div class="px-1 py-1">
                    <slot />
                </div>
            </MenuItems>
        </transition>
    </Menu>
</template>
