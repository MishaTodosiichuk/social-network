<script setup lang="ts" generic="T extends { id: number | string }">
import { computed, ref } from 'vue';
import TextInput from '@/Components/TextInput.vue';

interface Props {
    items: T[];
    searchKey?: keyof T;
    placeholder?: string;
    emptyText?: string;
    noResultsText?: string;
    listClass?: string;
}

const props = withDefaults(defineProps<Props>(), {
    items: () => [],
    searchKey: 'title' as keyof T,
    placeholder: 'Type to search',
    emptyText: 'Nothing found here yet.',
    noResultsText: 'No matching results.',
    listClass: 'max-h-60 overflow-y-auto',
});

const searchKeyword = ref('');

const filteredItems = computed(() => {
    const query = searchKeyword.value.trim().toLowerCase();
    if (!query) {
        return props.items;
    }

    return props.items.filter((item) => {
        const value = item[props.searchKey];
        return String(value ?? '').toLowerCase().includes(query);
    });
});
</script>

<template>
    <div>
        <TextInput
            v-model="searchKeyword"
            :placeholder="placeholder"
            class="w-full"
        />

        <div class="mt-3" :class="listClass">
            <div
                v-if="!filteredItems.length"
                class="text-gray-400 text-center p-3"
            >
                {{ searchKeyword.trim() ? noResultsText : (items.length ? noResultsText : emptyText) }}
            </div>
            <div v-else class="space-y-1">
                <slot
                    v-for="item in filteredItems"
                    :key="item.id"
                    :item="item"
                />
            </div>
        </div>
    </div>
</template>
