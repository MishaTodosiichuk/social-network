export interface SelectedImage {
    file: File;
    previewUrl: string;
}

export function extractImageFromChangeEvent(
    event: Event,
    options?: {
        resetInput?: boolean;
    }
): Promise<SelectedImage | null> {
    const input = event.target as HTMLInputElement | null;
    const file = input?.files?.[0];

    if (!file) {
        return Promise.resolve(null);
    }

    if (!file.type.startsWith('image/')) {
        if (input && options?.resetInput !== false) {
            input.value = '';
        }
        return Promise.resolve(null);
    }

    return new Promise((resolve, reject) => {
        const reader = new FileReader();

        reader.onload = () => {
            if (input && options?.resetInput !== false) {
                input.value = '';
            }

            if (typeof reader.result === 'string') {
                resolve({
                    file,
                    previewUrl: reader.result,
                });
            } else {
                resolve(null);
            }
        };

        reader.onerror = () => {
            if (input && options?.resetInput !== false) {
                input.value = '';
            }
            reject(reader.error ?? new Error('Failed to read image file.'));
        };

        reader.readAsDataURL(file);
    });
}
