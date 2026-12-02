export interface DownloadableFile {
    url?: string | null;
    name?: string | null;
}

export async function downloadFile(file: DownloadableFile): Promise<void> {
    if (!file.url) {
        return;
    }

    const fileName = file.name || "download";

    try {
        const response = await fetch(file.url, {
            credentials: "include",
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const blob = await response.blob();
        const objectUrl = URL.createObjectURL(blob);
        const link = document.createElement("a");
        link.href = objectUrl;
        link.download = fileName;
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(objectUrl);
    } catch {
        const link = document.createElement("a");
        link.href = file.url;
        link.download = fileName;
        link.target = "_blank";
        link.rel = "noopener noreferrer";
        document.body.appendChild(link);
        link.click();
        link.remove();
    }
}
