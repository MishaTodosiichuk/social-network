<script setup lang="ts">

import {Follower} from "@/enums/FollowerType";
import {Disclosure, DisclosureButton, DisclosurePanel} from "@headlessui/vue";
import SvgIcon from "@/Components/app/SvgIcon.vue";
import SearchableList from "@/Components/app/SearchableList.vue";
import FollowingItem from "@/Components/app/FollowingItem.vue";

interface Props {
    followers: Follower[];
}

withDefaults(defineProps<Props>(), {
    followers: () => [],
});

const title = 'My Friends';
const emptyText = "You don't have friends yet.";
const noResultText = 'No friends match your search.';
</script>

<template>
    <section class="px-3 py-3 bg-white rounded border lg:h-full overflow-hidden flex flex-col">
        <div class="block lg:hidden">
            <Disclosure v-slot="{ open }">
                <DisclosureButton class="text-left flex justify-between items-center w-full">
                    <h2 class="text-xl font-bold">
                        {{ title }}
                    </h2>
                    <SvgIcon
                        name="chevronRight"
                        :size="1.5"
                        class="transition-transform duration-200"
                        :class="{ 'rotate-90': open }"
                    />
                </DisclosureButton>
                <DisclosurePanel
                    static
                    class="grid transition-[grid-template-rows,opacity] duration-300 ease-out"
                    :class="open ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                >
                    <div class="min-h-0 overflow-hidden">
                        <SearchableList
                            :items="followers"
                            search-key="title"
                            :empty-text="emptyText"
                            :no-results-text="noResultText"
                            list-class="max-h-60 overflow-y-auto"
                            class="pt-2"
                        >
                            <template #default="{ item }">
                                <FollowingItem :follower="item" />
                            </template>
                        </SearchableList>
                    </div>
                </DisclosurePanel>
            </Disclosure>
        </div>
        <div class="hidden lg:flex flex-col overflow-hidden flex-1 min-h-0">
            <h2 class="text-xl font-bold mb-4">
                {{ title }}
            </h2>
            <SearchableList
                :items="followers"
                search-key="title"
                :empty-text="emptyText"
                :no-results-text="noResultText"
                list-class="h-[300px] lg:h-full overflow-auto"
                class="flex flex-col flex-1 min-h-0"
            >
                <template #default="{ item }">
                    <FollowingItem :follower="item" />
                </template>
            </SearchableList>
        </div>
    </section>
</template>
