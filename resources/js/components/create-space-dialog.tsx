import { Form } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { useState } from 'react';
import SpaceController from '@/actions/App/Http/Controllers/SpaceController';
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
import { spaceColors } from '@/lib/tasks';
import { cn } from '@/lib/utils';
import type { SpaceColor } from '@/types';

export default function CreateSpaceDialog({
    children,
}: {
    children: ReactNode;
}) {
    const [open, setOpen] = useState(false);
    const [color, setColor] = useState<SpaceColor>('blue');

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <DialogTrigger asChild>{children}</DialogTrigger>
            <DialogContent className="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>New space</DialogTitle>
                    <DialogDescription>
                        A space is a context such as your day job or your
                        freelance work. It starts with default statuses and task
                        types.
                    </DialogDescription>
                </DialogHeader>

                <Form
                    {...SpaceController.store.form()}
                    onSuccess={() => setOpen(false)}
                    className="grid gap-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="flex gap-2">
                                <div className="grid w-16 gap-2">
                                    <Label htmlFor="space-icon">Icon</Label>
                                    <Input
                                        id="space-icon"
                                        name="icon"
                                        maxLength={16}
                                        placeholder="💼"
                                        className="text-center"
                                    />
                                </div>
                                <div className="grid flex-1 gap-2">
                                    <Label htmlFor="space-name">Name</Label>
                                    <Input
                                        id="space-name"
                                        name="name"
                                        required
                                        autoFocus
                                        maxLength={100}
                                        placeholder="Freelance"
                                    />
                                </div>
                            </div>
                            <InputError message={errors.name ?? errors.icon} />

                            <div className="grid gap-2">
                                <Label>Color</Label>
                                <input
                                    type="hidden"
                                    name="color"
                                    value={color}
                                />
                                <div
                                    role="radiogroup"
                                    aria-label="Color"
                                    className="flex gap-2"
                                >
                                    {(
                                        Object.keys(spaceColors) as SpaceColor[]
                                    ).map((option) => (
                                        <button
                                            key={option}
                                            type="button"
                                            role="radio"
                                            aria-checked={color === option}
                                            aria-label={option}
                                            onClick={() => setColor(option)}
                                            style={{
                                                backgroundColor:
                                                    spaceColors[option],
                                            }}
                                            className={cn(
                                                'size-6 rounded-full ring-offset-2 ring-offset-background transition-shadow duration-100',
                                                color === option &&
                                                    'ring-2 ring-ring',
                                            )}
                                        />
                                    ))}
                                </div>
                                <InputError message={errors.color} />
                            </div>

                            <DialogFooter>
                                <Button disabled={processing}>
                                    Create space
                                </Button>
                            </DialogFooter>
                        </>
                    )}
                </Form>
            </DialogContent>
        </Dialog>
    );
}
