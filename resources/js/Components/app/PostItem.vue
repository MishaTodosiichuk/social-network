<script setup lang="ts">
import {Disclosure, DisclosureButton} from '@headlessui/vue';
import {Post} from '@/types/post';
import SvgIcon from '@/Components/app/SvgIcon.vue';
import ExpandableHeight from "@/Components/app/ExpandableHeight.vue";
import {formatDate, formatTimeAgo} from "@/helpers/formatter-date";

interface Props {
    post: Post;
}

const props = withDefaults(defineProps<Props>(), {
    post: () => ({
        id: '',
        body: '',
        created_at: '',
        author: {
            id: '',
            name: '',
            username: '',
            avatar_url: '',
        },
        group: null,
        attachments: [],
    }),
});

function isImage(mime: string): boolean {
    return mime.startsWith('image/');
}
</script>

<template>
    <article class="bg-white rounded p-4 shadow mb-3">
        <header class="flex items-center gap-2 mb-3">
            <a href="#" @click.prevent>
                <img
                    class="w-[40px] h-[40px] rounded-full border-2 object-cover hover:border-blue-500 transition-all"
                    :src="post.author.avatar_url"
                    :alt="post.author.name"
                >
            </a>
            <div>
                <h4 class="font-bold">
                    <a href="#" @click.prevent class="hover:underline">
                        {{ post.author.name }}
                    </a>
                    <template v-if="post.group">
                        <span class="mx-1 text-gray-400">&gt;</span>
                        <a href="#" @click.prevent class="hover:underline">
                            {{ post.group?.title }}
                        </a>
                    </template>
                </h4>
                <small
                    class="text-gray-400"
                    :title="formatDate(post.created_at)"
                >
                    {{ formatTimeAgo(post.created_at) }}
                </small>
            </div>
        </header>

        <section class="mb-3">
            <p v-if="post.body.length <= 200" class="whitespace-pre-line">
                {{ post.body }}
            </p>

            <Disclosure v-else v-slot="{ open }">
                <ExpandableHeight
                    :expanded="open"
                    :collapsed-height="96"
                >
                    <p class="whitespace-pre-line">
                        {{ post.body }}
                    </p>
                </ExpandableHeight>

                <div class="flex justify-end mt-1">
                    <DisclosureButton
                        type="button"
                        class="text-blue-500 hover:underline text-sm cursor-pointer"
                    >
                        {{ open ? 'Read less' : 'Read More' }}
                    </DisclosureButton>
                </div>
            </Disclosure>
        </section>

        <section
            v-if="post.attachments?.length"
            class="grid grid-cols-2 lg:grid-cols-3 gap-3 mb-3"
        >
            <div
                v-for="attachment in post.attachments"
                :key="attachment.id"
                class="aspect-square bg-blue-100 flex flex-col items-center justify-center text-gray-600 relative group overflow-hidden rounded"
            >
                <button
                    type="button"
                    class="group/btn opacity-0 absolute w-8 h-8 bg-gray-600 rounded right-2 top-2 flex items-center justify-center hover:bg-gray-800 group-hover:opacity-100 transition-all cursor-pointer z-10"
                >
                    <SvgIcon
                        name="download"
                        :size="1.25"
                        class="text-gray-200 group-hover/btn:scale-110 group-hover/btn:text-white transition-all"
                    />
                </button>

                <img
                    v-if="isImage(attachment.mime)"
                    :src="attachment.url"
                    :alt="attachment.name"
                    class="w-full h-full object-cover"
                >
                <template v-else>
                    <SvgIcon
                        name="fileIcon"
                        :size="4"
                        class="text-gray-500"
                    />
                    <span class="text-gray-700 text-xs mt-1 px-2 text-center break-all">
                        {{ attachment.name }}
                    </span>
                </template>
            </div>
        </section>

        <footer class="flex gap-2">
            <button
                type="button"
                class="flex flex-1 items-center justify-center py-2 px-4 gap-1 bg-gray-100 hover:bg-gray-200 rounded-lg transition-all cursor-pointer"
                aria-label="Like"
            >
                <SvgIcon name="like" :size="1.5"/>
            </button>
            <button
                type="button"
                class="flex flex-1 items-center justify-center py-2 px-4 gap-1 bg-gray-100 hover:bg-gray-200 rounded-lg transition-all cursor-pointer"
                aria-label="Comment"
            >
                <SvgIcon name="comment" :size="1.5"/>
            </button>
        </footer>
    </article>
</template>
