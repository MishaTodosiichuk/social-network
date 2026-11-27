import { computed, onBeforeUnmount, ref, type Ref } from "vue";

export type BannerType = "warning" | "error" | "success";

interface UseBannerNotificationOptions {
    hasUnsaved: Ref<boolean>;
    error: Ref<string | null>;
    unsavedTitle?: string;
    unsavedMessage?: string;
    errorTitle?: string;
    successTitle?: string;
    durationMs?: number;
}

export function useBannerNotification(options: UseBannerNotificationOptions) {
    const {
        hasUnsaved,
        error,
        unsavedTitle = "Unsaved profile changes",
        unsavedMessage = "You have unsaved profile image changes.",
        errorTitle = "Error",
        successTitle = "Success",
        durationMs = 3000,
    } = options;

    const successMessage = ref<string | null>(null);
    const submittedError = ref<string | null>(null);
    const errorDismissed = ref<boolean>(false);
    let successTimer: ReturnType<typeof setTimeout> | null = null;

    const activeError = computed<string | null>(() => {
        if (errorDismissed.value) {
            return null;
        }

        return submittedError.value ?? error.value;
    });

    const showBanner = computed<boolean>(() => {
        return Boolean(hasUnsaved.value || activeError.value || successMessage.value);
    });

    const bannerType = computed<BannerType>(() => {
        if (activeError.value) {
            return "error";
        }
        if (hasUnsaved.value) {
            return "warning";
        }
        return "success";
    });

    const bannerTitle = computed<string>(() => {
        if (activeError.value) {
            return errorTitle;
        }
        if (hasUnsaved.value) {
            return unsavedTitle;
        }
        return successTitle;
    });

    const bannerMessage = computed<string>(() => {
        if (activeError.value) {
            return activeError.value;
        }
        if (hasUnsaved.value) {
            return unsavedMessage;
        }
        return successMessage.value ?? "";
    });

    function clearSuccessTimer() {
        if (successTimer) {
            clearTimeout(successTimer);
            successTimer = null;
        }
    }

    function clearFeedback() {
        clearSuccessTimer();
        successMessage.value = null;
        submittedError.value = null;
        errorDismissed.value = false;
    }

    function showSuccessToast(message: string) {
        clearSuccessTimer();
        submittedError.value = null;
        errorDismissed.value = false;
        successMessage.value = message;
        successTimer = setTimeout(() => {
            successMessage.value = null;
            successTimer = null;
        }, durationMs);
    }

    function showErrorToast(message: string) {
        clearSuccessTimer();
        successMessage.value = null;
        errorDismissed.value = false;
        submittedError.value = message;
    }

    function dismissNotification() {
        clearSuccessTimer();
        successMessage.value = null;
        submittedError.value = null;
        errorDismissed.value = true;
    }

    onBeforeUnmount(() => {
        clearSuccessTimer();
    });

    return {
        showBanner,
        bannerType,
        bannerTitle,
        bannerMessage,
        clearFeedback,
        showSuccessToast,
        showErrorToast,
        dismissNotification,
    };
}
