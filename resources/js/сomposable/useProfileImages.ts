import { computed, onBeforeUnmount, ref, watch, type Ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { User } from '@/enums/UserType';

const MAX_FILE_SIZE_BYTES = 5 * 1024 * 1024; // 5 MB
const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

interface UseProfileImagesOptions {
    user: Ref<User>;
    onBeforeEdit?: () => void;
    onSaved?: () => void;
    onError?: (message: string) => void;
}

export function useImagePreviewAndValidation(onInvalidFile: (message: string) => void) {
    const previewUrl = ref<string | null>(null);
    const selectedFile = ref<File | null>(null);

    function revokeCurrentPreview() {
        if (previewUrl.value) {
            URL.revokeObjectURL(previewUrl.value);
            previewUrl.value = null;
        }
    }

    function validateAndSetFile(file: File | undefined): File | null {
        if (!file) {
            return null;
        }

        if (!ALLOWED_MIME_TYPES.includes(file.type)) {
            onInvalidFile('Unsupported format. Use JPG, PNG, or WebP.');
            return null;
        }

        if (file.size > MAX_FILE_SIZE_BYTES) {
            onInvalidFile('Image size must not exceed 5 MB.');
            return null;
        }

        revokeCurrentPreview();
        selectedFile.value = file;
        previewUrl.value = URL.createObjectURL(file);

        return file;
    }

    function resetSelection() {
        revokeCurrentPreview();
        selectedFile.value = null;
    }

    onBeforeUnmount(() => {
        revokeCurrentPreview();
    });

    return {
        previewUrl,
        selectedFile,
        validateAndSetFile,
        resetSelection,
    };
}

export function useProfileImages(options: UseProfileImagesOptions) {
    const uploadError = ref<string | null>(null);
    const isSaving = ref<boolean>(false);

    const handleInvalidFile = (message: string) => {
        uploadError.value = message;
        options.onError?.(message);
    };

    const cover = useImagePreviewAndValidation(handleInvalidFile);
    const avatar = useImagePreviewAndValidation(handleInvalidFile);

    const hasUnsavedImages = computed<boolean>(
        () => cover.selectedFile.value !== null || avatar.selectedFile.value !== null,
    );

    const resolvedCoverSrc = computed<string>(
        () => cover.previewUrl.value ?? options.user.value.cover_url ?? '/images/default-cover.jpg',
    );

    const resolvedAvatarSrc = computed<string>(
        () => avatar.previewUrl.value ?? options.user.value.avatar_url ?? '/images/default-avatar.png',
    );

    function onCoverChange(event: Event) {
        const input = event.target as HTMLInputElement | null;
        const file = input?.files?.[0];
        if (!file) {
            return;
        }

        uploadError.value = null;
        options.onBeforeEdit?.();
        cover.validateAndSetFile(file);

        if (input) {
            input.value = '';
        }
    }

    function onAvatarChange(event: Event) {
        const input = event.target as HTMLInputElement | null;
        const file = input?.files?.[0];
        if (!file) {
            return;
        }

        uploadError.value = null;
        options.onBeforeEdit?.();
        avatar.validateAndSetFile(file);

        if (input) {
            input.value = '';
        }
    }

    function cancelImageChanges() {
        uploadError.value = null;
        cover.resetSelection();
        avatar.resetSelection();
    }

    function saveImageChanges() {
        if (!hasUnsavedImages.value || isSaving.value) {
            return;
        }

        isSaving.value = true;
        uploadError.value = null;

        const formData = new FormData();
        if (cover.selectedFile.value) {
            formData.append('cover', cover.selectedFile.value);
        }
        if (avatar.selectedFile.value) {
            formData.append('avatar', avatar.selectedFile.value);
        }

        router.post(route('profile.update.images'), formData, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                cover.resetSelection();
                avatar.resetSelection();
                options.onSaved?.();
            },
            onError: (errors) => {
                const message =
                    errors.cover ??
                    errors.avatar ??
                    Object.values(errors)[0] ??
                    'Failed to upload profile images.';
                uploadError.value = message;
                options.onError?.(message);
            },
            onFinish: () => {
                isSaving.value = false;
            },
        });
    }

    watch(
        () => options.user.value.id,
        () => {
            cancelImageChanges();
        },
    );

    return {
        uploadError,
        isSaving,
        hasUnsavedImages,
        resolvedCoverSrc,
        resolvedAvatarSrc,
        onCoverChange,
        onAvatarChange,
        saveImageChanges,
        cancelImageChanges,
    };
}
