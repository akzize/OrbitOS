import { Head, router, setLayoutProps, usePage } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { useRef, useState } from 'react';
import { toast } from 'sonner';
import TaskController from '@/actions/App/Http/Controllers/TaskController';
import type { TaskChanges } from '@/components/tasks/task-peek';
import TaskPeek from '@/components/tasks/task-peek';
import TaskRow from '@/components/tasks/task-row';
import { useHotkeys } from '@/hooks/use-hotkeys';
import type { Status, Task, TaskScope } from '@/types';

type Props = {
    scope: TaskScope;
    statuses: Status[];
    tasks: Task[];
};

export default function TasksIndex({ scope, statuses, tasks }: Props) {
    const { url } = usePage();
    const titleInput = useRef<HTMLInputElement>(null);
    const [selectedId, setSelectedId] = useState<number | null>(null);
    const [peekId, setPeekId] = useState<number | null>(null);
    const [statusMenuId, setStatusMenuId] = useState<number | null>(null);

    setLayoutProps({ breadcrumbs: [{ title: scope.title, href: url }] });

    const selected = tasks.find(({ id }) => id === selectedId) ?? null;
    const openCount = tasks.filter(({ done_at }) => done_at === null).length;

    const createTask = (event: FormEvent<HTMLFormElement>): void => {
        event.preventDefault();

        const title = titleInput.current?.value.trim();

        if (!title || !titleInput.current) {
            return;
        }

        titleInput.current.value = '';

        router.post(
            TaskController.store.url(),
            {
                title,
                project_id: scope.project_id ?? null,
                space_id: scope.space_id ?? null,
            },
            {
                preserveScroll: true,
                preserveState: true,
                onError: () => toast.error('The task could not be created.'),
            },
        );
    };

    const updateTask = (task: Task, changes: TaskChanges): void => {
        const status = statuses.find(({ id }) => id === changes.status_id);

        // A move renumbers the task on the server, so only the other changes are shown early.
        const visit =
            changes.project_id === undefined
                ? router.optimistic<Props>((props) => ({
                      tasks: props.tasks.map((current) =>
                          current.id === task.id
                              ? {
                                    ...current,
                                    ...changes,
                                    done_at: !status
                                        ? current.done_at
                                        : status.category === 'done'
                                          ? (current.done_at ??
                                            new Date().toISOString())
                                          : null,
                                }
                              : current,
                      ),
                  }))
                : router;

        visit.patch(TaskController.update.url(task.id), changes, {
            preserveScroll: true,
            preserveState: true,
            onError: () => toast.error('The change could not be saved.'),
        });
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
        const done = statuses.find(({ category }) => category === 'done');

        if (selected && done && selected.status_id !== null) {
            updateTask(selected, { status_id: done.id });
        }
    };

    useHotkeys({
        j: () => moveSelection(1),
        arrowdown: () => moveSelection(1),
        k: () => moveSelection(-1),
        arrowup: () => moveSelection(-1),
        c: () => titleInput.current?.focus(),
        space: () => selected && setPeekId(selected.id),
        enter: () => selected && setPeekId(selected.id),
        s: () =>
            selected &&
            selected.status_id !== null &&
            setStatusMenuId(selected.id),
        'ctrl+enter': completeSelected,
    });

    return (
        <>
            <Head title={scope.title} />

            <div className="mx-auto flex w-full max-w-4xl animate-page-in flex-col gap-4 px-4 py-8 md:px-8">
                <header className="flex flex-col gap-1 px-2">
                    <h1 className="text-3xl font-bold tracking-tight">
                        {scope.icon && (
                            <span className="mr-2">{scope.icon}</span>
                        )}
                        {scope.title}
                    </h1>
                    <p className="text-xs text-muted-foreground">
                        {openCount} open · {tasks.length - openCount} done
                    </p>
                </header>

                <form onSubmit={createTask} className="px-2">
                    <input
                        ref={titleInput}
                        aria-label="New task"
                        maxLength={255}
                        placeholder={
                            scope.type === 'inbox'
                                ? 'Capture a task…'
                                : 'New task…'
                        }
                        onKeyDown={(event) => {
                            if (event.key === 'Escape') {
                                event.currentTarget.blur();
                            }
                        }}
                        className="h-9 w-full border-b bg-transparent outline-none placeholder:text-muted-foreground focus:border-primary"
                    />
                </form>

                {tasks.length === 0 ? (
                    <p className="px-2 text-muted-foreground">
                        No tasks here. Press <kbd>C</kbd> to add one.
                    </p>
                ) : (
                    <ul className="flex flex-col">
                        {tasks.map((task) => (
                            <TaskRow
                                key={task.id}
                                task={task}
                                statuses={statuses}
                                isSelected={task.id === selectedId}
                                isStatusMenuOpen={task.id === statusMenuId}
                                onStatusMenuOpenChange={(open) =>
                                    setStatusMenuId(open ? task.id : null)
                                }
                                onSelect={() => setSelectedId(task.id)}
                                onOpen={() => setPeekId(task.id)}
                                onStatusChange={(status) =>
                                    updateTask(task, { status_id: status.id })
                                }
                            />
                        ))}
                    </ul>
                )}

                {tasks.length > 0 && (
                    <p className="px-2 text-xs text-muted-foreground">
                        <kbd>J</kbd> <kbd>K</kbd> move · <kbd>Space</kbd> open
                        {statuses.length > 0 && (
                            <>
                                {' '}
                                · <kbd>S</kbd> status · <kbd>Ctrl</kbd>{' '}
                                <kbd>Enter</kbd> done
                            </>
                        )}{' '}
                        · <kbd>C</kbd> new task
                    </p>
                )}
            </div>

            <TaskPeek
                task={tasks.find(({ id }) => id === peekId) ?? null}
                statuses={statuses}
                onClose={() => setPeekId(null)}
                onChange={updateTask}
            />
        </>
    );
}
