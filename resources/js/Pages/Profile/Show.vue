<script setup lang="ts">
import {computed, ref, toRef, watch} from "vue";
import { usePage } from "@inertiajs/vue3";
import { Tab, TabGroup, TabList, TabPanel, TabPanels } from "@headlessui/vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import TabItem from "@/Pages/Profile/Partials/TabItem.vue";
import Edit from "@/Pages/Profile/Edit.vue";
import SvgIcon from "@/Components/app/SvgIcon.vue";
import StatusBanner from "@/Pages/Profile/StatusBanner.vue";
import { User } from "@/enums/UserType";
import { isSameUser } from "@/helpers/auth";
import {useProfileImages} from "@/сomposable/useProfileImages";
import {useBannerNotification} from "@/сomposable/useBannerNotification";
import {FlashBanner} from "@/enums/FlashBannerType";

const props = defineProps<{
    user: User;
}>();

const page = usePage();
const coverInput = ref<HTMLInputElement | null>(null);
const avatarInput = ref<HTMLInputElement | null>(null);

const authUser = computed(() => page.props.auth.user as User | null);
const isOwnProfile = computed<boolean>(() => isSameUser(props.user, authUser.value));

const images = useProfileImages({
    user: toRef(props, "user"),
    onBeforeEdit: () => banner.clearFeedback(),
    onSaved: () => banner.showSuccessToast("Profile images updated successfully."),
    onError: () => banner.clearFeedback(),
});

const uploadErrorRef = computed<string | null>(() => images.uploadError.value);

const banner = useBannerNotification({
    hasUnsaved: images.hasUnsavedImages,
    error: uploadErrorRef,
});

function handleEditSaved(message = "Profile updated successfully.") {
    banner.showSuccessToast(message);
}

function handleEditError(message: string) {
    banner.showErrorToast(message);
}

watch(
    () => page.props.flash?.banner as FlashBanner | null | undefined,
    (flashBanner) => {
        if (!flashBanner?.message) {
            return;
        }

        if (flashBanner.type === 'error') {
            banner.showErrorToast(flashBanner.message);
            return;
        }

        banner.showSuccessToast(flashBanner.message);
    },
    { immediate: true }
);
</script>

<template>
    <AuthenticatedLayout>
        <div class="relative h-[calc(100vh-4rem)] overflow-hidden">
            <section class="pointer-events-none fixed top-18 right-4 z-30 flex w-full max-w-sm justify-end">
                <StatusBanner
                    class="pointer-events-auto w-full"
                    :show="banner.showBanner.value"
                    :type="banner.bannerType.value"
                    :with-actions="banner.bannerType.value === 'warning'"
                    :closable="banner.bannerType.value !== 'warning'"
                    :saving="images.isSaving.value"
                    :title="banner.bannerTitle.value"
                    :message="banner.bannerMessage.value"
                    @save="images.saveImageChanges"
                    @cancel="images.cancelImageChanges"
                    @close="banner.dismissNotification"
                />
            </section>

            <section class="max-w-3xl w-full mx-auto h-[calc(100vh-4rem)] overflow-y-auto pb-4">
                <div class="group relative bg-white">
                    <img
                        :src="images.resolvedCoverSrc.value"
                        :alt="`${user.name} cover`"
                        class="w-full h-[200px] object-cover"
                    >

                    <template v-if="isOwnProfile">
                        <input
                            ref="coverInput"
                            type="file"
                            accept="image/*"
                            class="hidden"
                            @change="images.onCoverChange"
                        >
                        <button
                            type="button"
                            class="absolute top-2 right-2 bg-gray-50 hover:bg-gray-100 text-gray-700 hover:text-gray-900 py-1 px-2.5 text-xs flex items-center rounded shadow-sm opacity-0 group-hover:opacity-100 focus:opacity-100 transition-all cursor-pointer"
                            @click="coverInput?.click()"
                        >
                            <SvgIcon
                                name="camera"
                                :size="1"
                                class="mr-1.5"
                            />
                            Update Cover Image
                        </button>
                    </template>

                    <div class="flex items-end">
                        <div class="relative ml-[48px] -mt-[64px] w-[128px] h-[128px] shrink-0">
                            <img
                                :src="images.resolvedAvatarSrc.value"
                                :alt="`${user.name} avatar`"
                                class="w-full h-full object-cover shadow rounded-full bg-white"
                            >
                            <template v-if="isOwnProfile">
                                <input
                                    ref="avatarInput"
                                    type="file"
                                    accept="image/*"
                                    class="hidden"
                                    @change="images.onAvatarChange"
                                >
                                <button
                                    type="button"
                                    aria-label="Update avatar"
                                    class="absolute bottom-1 right-1 w-8 h-8 rounded-full bg-gray-800/80 hover:bg-gray-900 text-white flex items-center justify-center shadow cursor-pointer"
                                    @click="avatarInput?.click()"
                                >
                                    <SvgIcon
                                        name="camera"
                                        :size="1"
                                    />
                                </button>
                            </template>
                        </div>

                        <div class="flex justify-start items-center flex-1 p-4">
                            <h1 class="font-bold text-lg">{{ user.name }}</h1>
                        </div>
                    </div>
                </div>

                <div class="border-t">
                    <TabGroup>
                        <TabList class="flex bg-white">
                            <Tab v-slot="{ selected }" as="template">
                                <TabItem :selected="selected" text="Posts"/>
                            </Tab>
                            <Tab v-slot="{ selected }" as="template">
                                <TabItem :selected="selected" text="Followers"/>
                            </Tab>
                            <Tab v-slot="{ selected }" as="template">
                                <TabItem :selected="selected" text="Followings"/>
                            </Tab>
                            <Tab v-slot="{ selected }" as="template">
                                <TabItem :selected="selected" text="Photos"/>
                            </Tab>
                            <Tab v-if="isOwnProfile" v-slot="{ selected }" as="template">
                                <TabItem :selected="selected" text="My profile"/>
                            </Tab>
                        </TabList>

                        <TabPanels class="mt-4 ">
                            <TabPanel class="shadow">
                                Posts content
                            </TabPanel>
                            <TabPanel class="shadow">
                                Followers content
                            </TabPanel>
                            <TabPanel class="shadow">
                                Followings content
                            </TabPanel>
                            <TabPanel class="shadow">
                                Photos content
                            </TabPanel>
                            <TabPanel v-if="isOwnProfile" class="shadow">
                                <Edit
                                    @saved="handleEditSaved"
                                    @error="handleEditError"
                                />
                            </TabPanel>
                        </TabPanels>
                    </TabGroup>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
