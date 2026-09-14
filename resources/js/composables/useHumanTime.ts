import { DateTime } from "luxon"

export type UseHumanTimeReturn = {
    humanTime: (item?: string) => string;
}

export function humanTime(item?: string): string {
    if (!item) return '';

    const time = DateTime.fromISO(item).toRelative()

    return time;
}

export function useHumanTime(): UseHumanTimeReturn {
    return { humanTime };
}
