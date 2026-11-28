export function handleAutoResizeEvent(event: Event, minHeight = 0): void {
    const target = event.target;
    if (target instanceof HTMLTextAreaElement) {
        autoResizeTextarea(target, minHeight);
    }
}

function autoResizeTextarea(textarea: HTMLTextAreaElement | null | undefined, minHeight = 0): void {
    if (!textarea) {
        return;
    }

    textarea.style.height = 'auto';
    const nextHeight = Math.max(textarea.scrollHeight, minHeight);
    textarea.style.height = `${nextHeight}px`;
}
