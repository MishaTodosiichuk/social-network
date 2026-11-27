import { computed, ref, type Ref } from "vue";
import { router, usePage } from "@inertiajs/vue3";
import { User } from "@/enums/UserType";
import { extractImageFromChangeEvent } from "@/helpers/file";

interface UseProfileImagesOptions {
    user: Ref<User>;
    onBeforeEdit?: () => void;
    onSaved?: () => void;
    onError?: () => void;
}

export function useProfileImages(options: UseProfileImagesOptions) {
    const { user, onBeforeEdit, onSaved, onError } = options;
    const page = usePage();

    const coverImageSrc = ref<string | null>(null);
    const coverFile = ref<File | null>(null);

    const avatarImageSrc = ref<string | null>(null);
    const avatarFile = ref<File | null>(null);

    const isSaving = ref<boolean>(false);

    const resolvedCoverSrc = computed<string>(() => {
        return (
            coverImageSrc.value
            ?? user.value.cover_url
            ?? "https://placehold.co/1000x300?text=No+Cover"
        );
    });

    const resolvedAvatarSrc = computed<string>(() => {
        return (
            avatarImageSrc.value
            ?? user.value.avatar_url
            ?? "https://placehold.co/200x200?text=Avatar"
        );
    });

    const hasUnsavedImages = computed<boolean>(() => {
        return Boolean(coverFile.value || avatarFile.value);
    });

    const uploadError = computed<string | null>(() => {
        const errors = page.props.errors as Record<string, string | undefined>;
        return errors.cover ?? errors.avatar ?? null;
    });

    async function onCoverChange(event: Event) {
        const result = await extractImageFromChangeEvent(event);
        if (!result) {
            return;
        }

        onBeforeEdit?.();
        coverFile.value = result.file;
        coverImageSrc.value = result.previewUrl;
    }

    async function onAvatarChange(event: Event) {
        const result = await extractImageFromChangeEvent(event);
        if (!result) {
            return;
        }

        onBeforeEdit?.();
        avatarFile.value = result.file;
        avatarImageSrc.value = result.previewUrl;
    }

    function cancelImageChanges() {
        coverFile.value = null;
        coverImageSrc.value = null;
        avatarFile.value = null;
        avatarImageSrc.value = null;
    }

    function saveImageChanges() {
        if (!hasUnsavedImages.value || isSaving.value) {
            return;
        }

        const formData = new FormData();

        if (coverFile.value) {
            formData.append("cover", coverFile.value);
        }

        if (avatarFile.value) {
            formData.append("avatar", avatarFile.value);
        }

        isSaving.value = true;

        router.post(route("profile.update.images"), formData, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                cancelImageChanges();
                onSaved?.();
            },
            onError: () => {
                onError?.();
            },
            onFinish: () => {
                isSaving.value = false;
            },
        });
    }

    return {
        isSaving,
        resolvedCoverSrc,
        resolvedAvatarSrc,
        hasUnsavedImages,
        uploadError,
        onCoverChange,
        onAvatarChange,
        cancelImageChanges,
        saveImageChanges,
    };
}
