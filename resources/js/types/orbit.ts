export type StatusCategory =
    | 'backlog'
    | 'todo'
    | 'in_progress'
    | 'waiting'
    | 'review'
    | 'done'
    | 'cancelled';

export type Priority = 'urgent' | 'high' | 'medium' | 'low';

export type SpaceColor =
    | 'gray'
    | 'brown'
    | 'orange'
    | 'yellow'
    | 'green'
    | 'blue'
    | 'purple'
    | 'pink'
    | 'red';

export type ProjectSummary = {
    id: number;
    name: string;
    key: string;
    icon: string | null;
};

export type SpaceSummary = {
    id: number;
    name: string;
    slug: string;
    icon: string | null;
    color: SpaceColor;
    projects: ProjectSummary[];
};

export type Status = {
    id: number;
    space_id: number;
    name: string;
    category: StatusCategory;
};

export type Task = {
    id: number;
    identifier: string | null;
    title: string;
    priority: Priority | null;
    due_date: string | null;
    done_at: string | null;
    status_id: number | null;
    space_id: number | null;
    project_id: number | null;
    /** Whether the task is one of today's focus tasks. */
    is_focus: boolean;
};

export type TaskScope = {
    type: 'inbox' | 'space' | 'project';
    title: string;
    icon: string | null;
    space_id?: number;
    project_id?: number;
};
