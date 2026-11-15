import { Form } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { useState } from 'react';
import ProjectController from '@/actions/App/Http/Controllers/ProjectController';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { SpaceSummary } from '@/types';

/**
 * Suggest a key from the project name: initials for several words ("Repression
 * dashboard" → "RD"), the first three letters for one word ("Website" → "WEB").
 */
const suggestKey = (name: string): string => {
    const words = name
        .toUpperCase()
        .replace(/[^A-Z0-9 ]/g, '')
        .split(' ')
        .filter(Boolean);

    const key =
        words.length > 1
            ? words.map((word) => word[0]).join('')
            : (words[0] ?? '').slice(0, 3);

    return key.replace(/^[0-9]+/, '').slice(0, 6);
};

export default function CreateProjectDialog({
    space,
    children,
}: {
    space: SpaceSummary;
    children: ReactNode;
}) {
    const [open, setOpen] = useState(false);
    const [name, setName] = useState('');
    const [key, setKey] = useState<string | null>(null);

    const onOpenChange = (next: boolean): void => {
        setOpen(next);

        if (!next) {
            setName('');
            setKey(null);
        }
    };

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogTrigger asChild>{children}</DialogTrigger>
            <DialogContent className="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>New project in {space.name}</DialogTitle>
                    <DialogDescription>
                        The key prefixes task IDs, like{' '}
                        <span className="font-mono">
                            {(key ?? suggestKey(name)) || 'KEY'}-42
                        </span>
                        .
                    </DialogDescription>
                </DialogHeader>

                <Form
                    {...ProjectController.store.form(space.slug)}
                    onSuccess={() => onOpenChange(false)}
                    className="grid gap-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="flex gap-2">
                                <div className="grid flex-1 gap-2">
                                    <Label htmlFor="project-name">Name</Label>
                                    <Input
                                        id="project-name"
                                        name="name"
                                        required
                                        autoFocus
                                        maxLength={100}
                                        value={name}
                                        onChange={(event) =>
                                            setName(event.target.value)
                                        }
                                        placeholder="Repression dashboard"
                                    />
                                </div>
                                <div className="grid w-24 gap-2">
                                    <Label htmlFor="project-key">Key</Label>
                                    <Input
                                        id="project-key"
                                        name="key"
                                        required
                                        maxLength={6}
                                        value={key ?? suggestKey(name)}
                                        onChange={(event) =>
                                            setKey(
                                                event.target.value.toUpperCase(),
                                            )
                                        }
                                        placeholder="REP"
                                        className="font-mono uppercase"
                                    />
                                </div>
                            </div>
                            <InputError message={errors.name ?? errors.key} />

                            <DialogFooter>
                                <Button disabled={processing}>
                                    Create project
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
