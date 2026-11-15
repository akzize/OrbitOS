import type { Priority, SpaceColor, StatusCategory } from '@/types';

/** Pill classes per status category — DESIGN.md §2.4. */
export const statusClasses: Record<StatusCategory, string> = {
    backlog: 'bg-status-backlog/15 text-status-backlog',
    todo: 'bg-status-todo/15 text-status-todo',
    in_progress: 'bg-status-progress/15 text-status-progress',
    waiting: 'bg-status-waiting/15 text-status-waiting',
    review: 'bg-status-review/15 text-status-review',
    done: 'bg-status-done/15 text-status-done',
    cancelled: 'bg-status-cancelled/15 text-status-cancelled',
};

export const priorityLabels: Record<Priority, string> = {
    urgent: 'Urgent',
    high: 'High',
    medium: 'Medium',
    low: 'Low',
};

/** Space accent colors are data, not theme tokens; these read well on every palette. */
export const spaceColors: Record<SpaceColor, string> = {
    gray: '#9b9a97',
    brown: '#a27763',
    orange: '#e07c1f',
    yellow: '#d9a516',
    green: '#2e9e83',
    blue: '#3b8fd6',
    purple: '#8a63d2',
    pink: '#d15796',
    red: '#e0564f',
};

export type DueLabel = {
    text: string;
    className: string;
};

const dayInMs = 24 * 60 * 60 * 1000;

/**
 * Describe a due date (YYYY-MM-DD) relative to the user's local today.
 */
export function dueLabel(dueDate: string, isDone: boolean): DueLabel {
    const today = new Date();
    const due = new Date(`${dueDate}T00:00:00`);
    const days = Math.round(
        (due.getTime() -
            new Date(
                today.getFullYear(),
                today.getMonth(),
                today.getDate(),
            ).getTime()) /
            dayInMs,
    );

    const text =
        days === 0
            ? 'Today'
            : days === 1
              ? 'Tomorrow'
              : days === -1
                ? 'Yesterday'
                : due.toLocaleDateString(undefined, {
                      day: 'numeric',
                      month: 'short',
                      year:
                          due.getFullYear() === today.getFullYear()
                              ? undefined
                              : 'numeric',
                  });

    if (isDone) {
        return { text, className: 'text-muted-foreground' };
    }

    if (days < 0) {
        return { text, className: 'text-due-late' };
    }

    if (days === 0) {
        return { text, className: 'text-due-today' };
    }

    return {
        text,
        className: days <= 2 ? 'text-due-soon' : 'text-muted-foreground',
    };
}
