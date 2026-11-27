<script setup lang="ts">
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';

defineProps<{
    mustVerifyEmail?: boolean;
    status?: string;
}>();

const emit = defineEmits<{
    error: [message: string];
}>();
</script>

<template>
    <div class="space-y-4">
        <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
            <UpdateProfileInformationForm
                :must-verify-email="mustVerifyEmail"
                :status="status"
                class="max-w-xl"
                @error="(msg: string) => emit('error', msg)"
            />
        </div>

        <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
            <UpdatePasswordForm
                class="max-w-xl"
                @error="(msg: string) => emit('error', msg)"
            />
        </div>

        <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
            <DeleteUserForm
                class="max-w-xl"
                @error="(msg: string) => emit('error', msg)"
            />
        </div>
    </div>
</template>
