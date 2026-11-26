<script setup lang="ts">
import {usePage} from "@inertiajs/vue3";
import {Tab, TabGroup, TabList, TabPanel, TabPanels} from "@headlessui/vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import TabItem from "@/Pages/Profile/Partials/TabItem.vue";
import Edit from "@/Pages/Profile/Edit.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SvgIcon from "@/Components/app/SvgIcon.vue";
import {User} from "@/enums/UserType";
import {computed} from "vue";
import {isSameUser} from "@/helpers/auth";

const props = defineProps<{
    user: User;
}>();

const page = usePage();
const authUser = computed(() => page.props.auth.user as User | null);

const isOwnProfile = computed<boolean>(() => {
    return isSameUser(props.user, authUser.value);
});

</script>

<template>
    <AuthenticatedLayout>
        <section class="max-w-3xl w-full mx-auto h-[calc(100vh-4rem)] overflow-y-auto">
            <div class="bg-white">
                <img
                    src="https://placehold.co/1000x1000"
                    :alt="`${user.name} cover`"
                    class="w-full h-[200px] object-cover"
                >
                <div class="flex items-end">
                    <img
                        src="https://placehold.co/200x200"
                        :alt="`${user.name} avatar`"
                        class="ml-[48px] -mt-[64px] w-[128px] h-[128px] object-cover shadow rounded-full bg-white"
                    >
                    <div class="flex justify-between items-center flex-1 p-4">
                        <h1 class="font-bold text-lg">{{ user.name }}</h1>
                        <PrimaryButton
                            v-if="isOwnProfile"
                            type="button"
                        >
                            <SvgIcon name="pencil" :size="1" class="mr-2" />
                            Edit Profile
                        </PrimaryButton>
                    </div>
                </div>
            </div>

            <div class="border-t">
                <TabGroup>
                    <TabList class="flex bg-white">
                        <Tab v-if="isOwnProfile" v-slot="{ selected }" as="template">
                            <TabItem :selected="selected" text="About" />
                        </Tab>
                        <Tab v-slot="{ selected }" as="template">
                            <TabItem :selected="selected" text="Posts" />
                        </Tab>
                        <Tab v-slot="{ selected }" as="template">
                            <TabItem :selected="selected" text="Followers" />
                        </Tab>
                        <Tab v-slot="{ selected }" as="template">
                            <TabItem :selected="selected" text="Followings" />
                        </Tab>
                        <Tab v-slot="{ selected }" as="template">
                            <TabItem :selected="selected" text="Photos" />
                        </Tab>
                    </TabList>

                    <TabPanels class="mt-2">
                        <TabPanel v-if="isOwnProfile" class="bg-white p-3 shadow">
                            <Edit />
                        </TabPanel>
                        <TabPanel class="bg-white p-3 shadow">
                            Posts content
                        </TabPanel>
                        <TabPanel class="bg-white p-3 shadow">
                            Followers content
                        </TabPanel>
                        <TabPanel class="bg-white p-3 shadow">
                            Followings content
                        </TabPanel>
                        <TabPanel class="bg-white p-3 shadow">
                            Photos content
                        </TabPanel>
                    </TabPanels>
                </TabGroup>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
