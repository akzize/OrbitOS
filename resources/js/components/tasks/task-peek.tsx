import { usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
} from '@/components/ui/sheet';
import { priorityLabels } from '@/lib/tasks';
import type { Priority, Status, Task } from '@/types';

export type TaskChanges = Partial<
    Pick<Task, 'title' | 'priority' | 'due_date' | 'status_id' | 'project_id'>
>;

type Props = {
    task: Task | null;
    statuses: Status[];
    onClose: () => void;
    onChange: (task: Task, changes: TaskChanges) => void;
};

const noPriority = 'none';

function Property({ label, children }: { label: string; children: ReactNode }) {
    return (
        <div className="flex min-h-8 items-center gap-2">
            <span className="w-24 shrink-0 text-xs font-medium text-muted-foreground">
                {label}
            </span>
            <div className="min-w-0 flex-1">{children}</div>
        </div>
    );
}

export default function TaskPeek({ task, statuses, onClose, onChange }: Props) {
    const { spaces } = usePage().props;

    return (
        <Sheet open={task !== null} onOpenChange={(open) => !open && onClose()}>
            <SheetContent className="w-full gap-0 sm:max-w-md">
                {task && (
                    <>
                        <SheetHeader className="gap-1 pr-12">
                            <SheetTitle className="font-mono text-xs font-normal text-muted-foreground">
                                {task.identifier ?? 'Inbox'}
                            </SheetTitle>
                            <SheetDescription className="sr-only">
                                Task details
                            </SheetDescription>
                            <input
                                key={`${task.id}-${task.title}`}
                                defaultValue={task.title}
                                aria-label="Title"
                                maxLength={255}
                                onBlur={(event) => {
                                    const title = event.target.value.trim();

                                    if (title === '') {
                                        event.target.value = task.title;
                                    } else if (title !== task.title) {
                                        onChange(task, { title });
                                    }
                                }}
                                onKeyDown={(event) => {
                                    if (event.key === 'Enter') {
                                        event.currentTarget.blur();
                                    }
                                }}
                                className="w-full bg-transparent text-xl font-semibold outline-none placeholder:text-muted-foreground"
                                placeholder="Untitled"
                            />
                        </SheetHeader>

                        <div className="grid gap-1 px-4">
                            {statuses.length > 0 && task.status_id !== null && (
                                <Property label="Status">
                                    <Select
                                        value={String(task.status_id)}
                                        onValueChange={(value) =>
                                            onChange(task, {
                                                status_id: Number(value),
                                            })
                                        }
                                    >
                                        <SelectTrigger
                                            size="sm"
                                            className="w-full"
                                            aria-label="Status"
                                        >
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {statuses.map((status) => (
                                                <SelectItem
                                                    key={status.id}
                                                    value={String(status.id)}
                                                >
                                                    {status.name}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                </Property>
                            )}

                            <Property label="Priority">
                                <Select
                                    value={task.priority ?? noPriority}
                                    onValueChange={(value) =>
                                        onChange(task, {
                                            priority:
                                                value === noPriority
                                                    ? null
                                                    : (value as Priority),
                                        })
                                    }
                                >
                                    <SelectTrigger
                                        size="sm"
                                        className="w-full"
                                        aria-label="Priority"
                                    >
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value={noPriority}>
                                            No priority
                                        </SelectItem>
                                        {(
                                            Object.keys(
                                                priorityLabels,
                                            ) as Priority[]
                                        ).map((priority) => (
                                            <SelectItem
                                                key={priority}
                                                value={priority}
                                            >
                                                {priorityLabels[priority]}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                            </Property>

                            <Property label="Due date">
                                <Input
                                    type="date"
                                    aria-label="Due date"
                                    className="h-8"
                                    value={task.due_date ?? ''}
                                    onChange={(event) =>
                                        onChange(task, {
                                            due_date:
                                                event.target.value || null,
                                        })
                                    }
                                />
                            </Property>

                            <Property label="Project">
                                <Select
                                    value={
                                        task.project_id === null
                                            ? ''
                                            : String(task.project_id)
                                    }
                                    onValueChange={(value) =>
                                        onChange(task, {
                                            project_id: Number(value),
                                        })
                                    }
                                >
                                    <SelectTrigger
                                        size="sm"
                                        className="w-full"
                                        aria-label="Project"
                                    >
                                        <SelectValue placeholder="Move to a project…" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {spaces
                                            .filter(
                                                (space) =>
                                                    space.projects.length > 0,
                                            )
                                            .map((space) => (
                                                <SelectGroup key={space.id}>
                                                    <SelectLabel>
                                                        {space.name}
                                                    </SelectLabel>
                                                    {space.projects.map(
                                                        (project) => (
                                                            <SelectItem
                                                                key={project.id}
                                                                value={String(
                                                                    project.id,
                                                                )}
                                                            >
                                                                {project.name}
                                                            </SelectItem>
                                                        ),
                                                    )}
                                                </SelectGroup>
                                            ))}
                                    </SelectContent>
                                </Select>
                            </Property>
                        </div>
                    </>
                )}
            </SheetContent>
        </Sheet>
    );
}
