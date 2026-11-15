import { Head } from '@inertiajs/react';
import TaskPeek from '@/components/tasks/task-peek';
import TaskRow from '@/components/tasks/task-row';
import TextLink from '@/components/text-link';
import { useTaskList } from '@/hooks/use-task-list';
import { inbox, today } from '@/routes';
import type { Status, Task } from '@/types';

type Section = {
    key: 'focus' | 'overdue' | 'due_today' | 'in_progress';
    title: string;
    tasks: Task[];
};

type Props = {
    /** The current day where the user lives, as YYYY-MM-DD. */
    date: string;
    statuses: Status[];
    sections: Section[];
};

export default function Today({ date, statuses, sections }: Props) {
    const tasks = sections.flatMap((section) => section.tasks);
    const list = useTaskList<Props>({
        tasks,
        statuses,
        mapTasks: (props, change) => ({
            sections: props.sections.map((section) => ({
                ...section,
                tasks: section.tasks.map(change),
            })),
        }),
    });

    const focusCount =
        sections.find(({ key }) => key === 'focus')?.tasks.length ?? 0;
    const openCount = tasks.filter(({ done_at }) => done_at === null).length;
    const day = new Date(`${date}T00:00:00`).toLocaleDateString(undefined, {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
    });

    return (
        <>
            <Head title="Today" />

            <div className="mx-auto flex w-full max-w-4xl animate-page-in flex-col gap-6 px-4 py-8 md:px-8">
                <header className="flex flex-col gap-1 px-2">
                    <h1 className="text-3xl font-bold tracking-tight">Today</h1>
                    <p className="text-xs text-muted-foreground tabular-nums">
                        {day} · {focusCount} in focus · {openCount} open
                    </p>
                </header>

                {tasks.length === 0 ? (
                    <p className="px-2 text-muted-foreground">
                        Nothing is due or in progress today. Open the{' '}
                        <TextLink href={inbox()}>Inbox</TextLink> or a project
                        and press <kbd>F</kbd> on a task to focus on it.
                    </p>
                ) : (
                    sections
                        .filter(
                            ({ key, tasks }) =>
                                key === 'focus' || tasks.length > 0,
                        )
                        .map((section) => (
                            <section
                                key={section.key}
                                aria-labelledby={`today-${section.key}`}
                                className="flex flex-col gap-1"
                            >
                                <h2
                                    id={`today-${section.key}`}
                                    className="px-2 text-xs font-medium text-muted-foreground tabular-nums"
                                >
                                    {section.title} · {section.tasks.length}
                                </h2>

                                {section.tasks.length === 0 ? (
                                    <p className="px-2 text-muted-foreground">
                                        No focus yet. Press <kbd>F</kbd> on a
                                        task to pin it here.
                                    </p>
                                ) : (
                                    <ul className="flex flex-col">
                                        {section.tasks.map((task) => (
                                            <TaskRow
                                                key={task.id}
                                                {...list.rowProps(task)}
                                            />
                                        ))}
                                    </ul>
                                )}
                            </section>
                        ))
                )}

                {tasks.length > 0 && (
                    <p className="px-2 text-xs text-muted-foreground">
                        <kbd>J</kbd> <kbd>K</kbd> move · <kbd>Space</kbd> open ·{' '}
                        <kbd>S</kbd> status · <kbd>Ctrl</kbd> <kbd>Enter</kbd>{' '}
                        done · <kbd>F</kbd> focus today
                    </p>
                )}
            </div>

            <TaskPeek {...list.peekProps} />
        </>
    );
}

Today.layout = {
    breadcrumbs: [
        {
            title: 'Today',
            href: today(),
        },
    ],
};
