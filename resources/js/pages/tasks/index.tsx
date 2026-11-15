import { Head, router, setLayoutProps, usePage } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { useRef } from 'react';
import { toast } from 'sonner';
import TaskController from '@/actions/App/Http/Controllers/TaskController';
import TaskPeek from '@/components/tasks/task-peek';
import TaskRow from '@/components/tasks/task-row';
import { useHotkeys } from '@/hooks/use-hotkeys';
import { useTaskList } from '@/hooks/use-task-list';
import type { Status, Task, TaskScope } from '@/types';

type Props = {
    scope: TaskScope;
    statuses: Status[];
    tasks: Task[];
};

export default function TasksIndex({ scope, statuses, tasks }: Props) {
    const { url } = usePage();
    const titleInput = useRef<HTMLInputElement>(null);
    const list = useTaskList<Props>({
        tasks,
        statuses,
        mapTasks: (props, change) => ({ tasks: props.tasks.map(change) }),
    });

    setLayoutProps({ breadcrumbs: [{ title: scope.title, href: url }] });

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

    useHotkeys({ c: () => titleInput.current?.focus() });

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
                            <TaskRow key={task.id} {...list.rowProps(task)} />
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
                        · <kbd>F</kbd> focus today · <kbd>C</kbd> new task
                    </p>
                )}
            </div>

            <TaskPeek {...list.peekProps} />
        </>
    );
}
