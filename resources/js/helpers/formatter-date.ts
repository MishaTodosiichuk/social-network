import dayjs from 'dayjs';
import localizedFormat from 'dayjs/plugin/localizedFormat';
import relativeTime from 'dayjs/plugin/relativeTime';

dayjs.extend(relativeTime);
dayjs.extend(localizedFormat);

function parseDayjsDate(isoDate: string | null | undefined) {
    if (!isoDate) {
        return null;
    }

    const parsed = dayjs(isoDate);

    return parsed.isValid() ? parsed : null;
}

export function formatDate(
    isoDate: string | null | undefined,
    locale = 'en',
): string {
    const date = parseDayjsDate(isoDate);

    if (!date) {
        return isoDate ?? '';
    }

    return date.locale(locale).format('lll');
}

export function formatTimeAgo(
    isoDate: string | null | undefined,
    locale = 'en',
): string {
    const date = parseDayjsDate(isoDate);

    if (!date) {
        return isoDate ?? '';
    }

    return date.locale(locale).fromNow();
}
