import { Check, Star } from 'lucide-react';
import { useEffect, useRef } from 'react';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { dueLabel, priorityLabels, statusClasses } from '@/lib/tasks';
import { cn } from '@/lib/utils';
import type { Status, Task } from '@/types';

type Props = {
    task: Task;
    statuses: Status[];
    isSelected: boolean;
    isStatusMenuOpen: boolean;
    onStatusMenuOpenChange: (open: boolean) => void;
    onSelect: () => void;
    onOpen: () => void;
    onStatusChange: (status: Status) => void;
    onFocusToggle: () => void;
};

export default function TaskRow({
    task,
    statuses,
    isSelected,
    isStatusMenuOpen,
    onStatusMenuOpenChange,
    onSelect,
    onOpen,
    onStatusChange,
    onFocusToggle,
}: Props) {
    const row = useRef<HTMLLIElement>(null);
    const status = statuses.find(({ id }) => id === task.status_id);
    const isDone = task.done_at !== null;
    const due = task.due_date ? dueLabel(task.due_date, isDone) : null;

    useEffect(() => {
        if (isSelected) {
            row.current?.scrollIntoView({ block: 'nearest' });
        }
    }, [isSelected]);

    return (
        <li
            ref={row}
            onClick={onOpen}
            onMouseEnter={onSelect}
            className={cn(
                'flex h-9 cursor-pointer items-center gap-3 rounded-md px-2 transition-colors duration-75',
                isSelected && 'bg-accent',
            )}
        >
            {status && (
                <DropdownMenu
                    open={isStatusMenuOpen}
                    onOpenChange={onStatusMenuOpenChange}
                >
                    <DropdownMenuTrigger
                        onClick={(event) => event.stopPropagation()}
                        className={cn(
                            'w-24 shrink-0 truncate rounded-sm px-1.5 py-0.5 text-left text-xs font-medium',
                            statusClasses[status.category],
                        )}
                    >
                        {status.name}
                    </DropdownMenuTrigger>
                    <DropdownMenuContent
                        align="start"
                        onClick={(event) => event.stopPropagation()}
                    >
                        {statuses.map((option) => (
                            <DropdownMenuItem
                                key={option.id}
                                onSelect={() => onStatusChange(option)}
                            >
                                <span
                                    className={cn(
                                        'rounded-sm px-1.5 py-0.5 text-xs font-medium',
                                        statusClasses[option.category],
                                    )}
                                >
                                    {option.name}
                                </span>
                                {option.id === status.id && (
                                    <Check className="ml-auto size-3.5" />
                                )}
                            </DropdownMenuItem>
                        ))}
                    </DropdownMenuContent>
                </DropdownMenu>
            )}

            {task.identifier && (
                <span className="w-16 shrink-0 font-mono text-xs text-muted-foreground tabular-nums">
                    {task.identifier}
                </span>
            )}

            <button
                type="button"
                className={cn(
                    'min-w-0 flex-1 truncate text-left',
                    isDone && 'text-muted-foreground line-through',
                )}
            >
                {task.title}
            </button>

            {task.priority && (
                <span
                    className={cn(
                        'shrink-0 text-xs',
                        task.priority === 'urgent' && !isDone
                            ? 'text-due-late'
                            : 'text-muted-foreground',
                    )}
                >
                    {priorityLabels[task.priority]}
                </span>
            )}

            {due && (
                <span
                    className={cn(
                        'w-20 shrink-0 text-right text-xs',
                        due.className,
                    )}
                >
                    {due.text}
                </span>
            )}

            <button
                type="button"
                aria-pressed={task.is_focus}
                aria-label={
                    task.is_focus
                        ? "Remove from today's focus"
                        : 'Focus on this today'
                }
                onClick={(event) => {
                    event.stopPropagation();
                    onFocusToggle();
                }}
                className={cn(
                    'flex size-6 shrink-0 items-center justify-center rounded-sm transition-colors duration-75 hover:text-foreground focus-visible:opacity-100',
                    task.is_focus ? 'text-primary' : 'text-muted-foreground',
                    !task.is_focus && !isSelected && 'opacity-0',
                )}
            >
                <Star
                    className={cn('size-4', task.is_focus && 'fill-current')}
                    strokeWidth={1.75}
                />
            </button>
        </li>
    );
}
