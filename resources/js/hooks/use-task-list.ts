import { router } from '@inertiajs/react';
import type { ComponentProps } from 'react';
import { useState } from 'react';
import { toast } from 'sonner';
import TaskController from '@/actions/App/Http/Controllers/TaskController';
import TaskFocusController from '@/actions/App/Http/Controllers/TaskFocusController';
import type TaskPeek from '@/components/tasks/task-peek';
import type { TaskChanges } from '@/components/tasks/task-peek';
import type TaskRow from '@/components/tasks/task-row';
import { useHotkeys } from '@/hooks/use-hotkeys';
import type { Status, Task } from '@/types';

type Options<PageProps> = {
    /** Every task on the page, in the order it is shown. */
    tasks: Task[];
    /** Every status the page received; a task only offers the ones of its own space. */
    statuses: Status[];
    /** Apply a change to every task held in the page props, so updates show before the server answers. */
    mapTasks: (
        props: PageProps,
        change: (task: Task) => Task,
    ) => Partial<PageProps>;
};

type TaskList = {
    selected: Task | null;
    rowProps: (task: Task) => ComponentProps<typeof TaskRow>;
    peekProps: ComponentProps<typeof TaskPeek>;
};

const visitOptions = {
    preserveScroll: true,
    preserveState: true,
    onError: () => toast.error('The change could not be saved.'),
};

/**
 * Everything a page needs to show tasks as a keyboard-driven list: the selected row, the
 * side peek, saving changes, focus for today and the task shortcuts.
 */
export function useTaskList<PageProps>({
    tasks,
    statuses,
    mapTasks,
}: Options<PageProps>): TaskList {
    const [selectedId, setSelectedId] = useState<number | null>(null);
    const [peekId, setPeekId] = useState<number | null>(null);
    const [statusMenuId, setStatusMenuId] = useState<number | null>(null);

    const selected = tasks.find(({ id }) => id === selectedId) ?? null;
    const peeked = tasks.find(({ id }) => id === peekId) ?? null;

    const statusesOf = (task: Task): Status[] =>
        statuses.filter(({ space_id }) => space_id === task.space_id);

    const showEarly = (task: Task, change: (task: Task) => Task) =>
        router.optimistic<PageProps>((props) =>
            mapTasks(props, (current) =>
                current.id === task.id ? change(current) : current,
            ),
        );

    const updateTask = (task: Task, changes: TaskChanges): void => {
        const status = statuses.find(({ id }) => id === changes.status_id);

        // A move renumbers the task on the server, so only the other changes are shown early.
        const visit =
            changes.project_id === undefined
                ? showEarly(task, (current) => ({
                      ...current,
                      ...changes,
                      done_at: !status
                          ? current.done_at
                          : status.category === 'done'
                            ? (current.done_at ?? new Date().toISOString())
                            : null,
                  }))
                : router;

        visit.patch(TaskController.update.url(task.id), changes, visitOptions);
    };

    const toggleFocus = (task: Task): void => {
        showEarly(task, (current) => ({
            ...current,
            is_focus: !current.is_focus,
        })).post(TaskFocusController.url(task.id), {}, visitOptions);
    };

    const moveSelection = (step: 1 | -1): void => {
        if (tasks.length === 0) {
            return;
        }

        const index = tasks.findIndex(({ id }) => id === selectedId);
        const next =
            index === -1
                ? step === 1
                    ? 0
                    : tasks.length - 1
                : Math.min(Math.max(index + step, 0), tasks.length - 1);

        setSelectedId(tasks[next].id);
    };

    const completeSelected = (): void => {
        const done =
            selected &&
            statusesOf(selected).find(({ category }) => category === 'done');

        if (selected && done) {
            updateTask(selected, { status_id: done.id });
        }
    };

    useHotkeys({
        j: () => moveSelection(1),
        arrowdown: () => moveSelection(1),
        k: () => moveSelection(-1),
        arrowup: () => moveSelection(-1),
        space: () => selected && setPeekId(selected.id),
        enter: () => selected && setPeekId(selected.id),
        s: () =>
            selected &&
            selected.status_id !== null &&
            setStatusMenuId(selected.id),
        f: () => selected && toggleFocus(selected),
        'ctrl+enter': completeSelected,
    });

    return {
        selected,
        rowProps: (task) => ({
            task,
            statuses: statusesOf(task),
            isSelected: task.id === selectedId,
            isStatusMenuOpen: task.id === statusMenuId,
            onStatusMenuOpenChange: (open) =>
                setStatusMenuId(open ? task.id : null),
            onSelect: () => setSelectedId(task.id),
            onOpen: () => setPeekId(task.id),
            onStatusChange: (status) =>
                updateTask(task, { status_id: status.id }),
            onFocusToggle: () => toggleFocus(task),
        }),
        peekProps: {
            task: peeked,
            statuses: peeked ? statusesOf(peeked) : [],
            onClose: () => setPeekId(null),
            onChange: updateTask,
        },
    };
}
