import { Link, usePage } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import CreateProjectDialog from '@/components/create-project-dialog';
import CreateSpaceDialog from '@/components/create-space-dialog';
import {
    SidebarGroup,
    SidebarGroupAction,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuAction,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarMenuSub,
    SidebarMenuSubButton,
    SidebarMenuSubItem,
} from '@/components/ui/sidebar';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { spaceColors } from '@/lib/tasks';
import { show as showProject } from '@/routes/projects';
import { show as showSpace } from '@/routes/spaces';

export function NavSpaces() {
    const { spaces } = usePage().props;
    const { isCurrentUrl } = useCurrentUrl();

    return (
        <SidebarGroup className="px-2 py-0">
            <SidebarGroupLabel>Spaces</SidebarGroupLabel>
            <CreateSpaceDialog>
                <SidebarGroupAction title="New space">
                    <Plus />
                    <span className="sr-only">New space</span>
                </SidebarGroupAction>
            </CreateSpaceDialog>

            <SidebarMenu>
                {spaces.length === 0 && (
                    <p className="px-2 py-1 text-xs text-muted-foreground group-data-[collapsible=icon]:hidden">
                        No spaces yet. Press + to add one.
                    </p>
                )}

                {spaces.map((space) => (
                    <SidebarMenuItem key={space.id}>
                        <SidebarMenuButton
                            asChild
                            isActive={isCurrentUrl(showSpace(space.slug))}
                            tooltip={{ children: space.name }}
                        >
                            <Link href={showSpace(space.slug)} prefetch>
                                <span className="flex size-4 shrink-0 items-center justify-center">
                                    {space.icon ?? (
                                        <span
                                            className="size-2 rounded-full"
                                            style={{
                                                backgroundColor:
                                                    spaceColors[space.color],
                                            }}
                                        />
                                    )}
                                </span>
                                <span>{space.name}</span>
                            </Link>
                        </SidebarMenuButton>

                        <CreateProjectDialog space={space}>
                            <SidebarMenuAction
                                showOnHover
                                title={`New project in ${space.name}`}
                            >
                                <Plus />
                                <span className="sr-only">
                                    New project in {space.name}
                                </span>
                            </SidebarMenuAction>
                        </CreateProjectDialog>

                        {space.projects.length > 0 && (
                            <SidebarMenuSub
                                style={{
                                    borderColor: spaceColors[space.color],
                                }}
                            >
                                {space.projects.map((project) => (
                                    <SidebarMenuSubItem key={project.id}>
                                        <SidebarMenuSubButton
                                            asChild
                                            isActive={isCurrentUrl(
                                                showProject(project.key),
                                            )}
                                        >
                                            <Link
                                                href={showProject(project.key)}
                                                prefetch
                                            >
                                                <span>
                                                    {project.icon
                                                        ? `${project.icon} `
                                                        : ''}
                                                    {project.name}
                                                </span>
                                            </Link>
                                        </SidebarMenuSubButton>
                                    </SidebarMenuSubItem>
                                ))}
                            </SidebarMenuSub>
                        )}
                    </SidebarMenuItem>
                ))}
            </SidebarMenu>
        </SidebarGroup>
    );
}
