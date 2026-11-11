import { Check } from 'lucide-react';
import type { Palette } from '@/hooks/use-palette';
import { usePalette } from '@/hooks/use-palette';
import { cn } from '@/lib/utils';

const options: { value: Palette; label: string; description: string }[] = [
    { value: 'paper', label: 'Paper', description: 'Neutral, blue accent' },
    { value: 'sand', label: 'Sand', description: 'Warm, terracotta accent' },
    { value: 'ink', label: 'Ink', description: 'Cool, indigo accent' },
];

export default function PalettePicker() {
    const { palette, updatePalette } = usePalette();

    return (
        <div
            role="radiogroup"
            aria-label="Color palette"
            className="grid gap-3 sm:grid-cols-3"
        >
            {options.map(({ value, label, description }) => (
                <button
                    key={value}
                    type="button"
                    role="radio"
                    aria-checked={palette === value}
                    onClick={() => updatePalette(value)}
                    className={cn(
                        'rounded-lg border p-2 text-left transition-colors duration-100 hover:bg-accent',
                        palette === value && 'border-primary',
                    )}
                >
                    {/* Preview inherits light/dark from <html> but uses its own palette. */}
                    <div
                        data-palette={value}
                        className="flex h-20 overflow-hidden rounded-md border bg-background"
                    >
                        <div className="flex w-1/3 flex-col gap-1.5 border-r bg-sidebar p-2">
                            <div className="h-1.5 w-full rounded-full bg-sidebar-accent" />
                            <div className="h-1.5 w-2/3 rounded-full bg-sidebar-accent" />
                        </div>
                        <div className="flex flex-1 flex-col gap-1.5 p-2">
                            <div className="h-2 w-1/2 rounded-full bg-foreground" />
                            <div className="h-1.5 w-full rounded-full bg-muted" />
                            <div className="h-1.5 w-3/4 rounded-full bg-muted" />
                            <div className="mt-auto h-3 w-8 rounded-sm bg-primary" />
                        </div>
                    </div>
                    <div className="mt-2 flex items-center justify-between px-1">
                        <div>
                            <div className="text-sm font-medium">{label}</div>
                            <div className="text-xs text-muted-foreground">
                                {description}
                            </div>
                        </div>
                        {palette === value && (
                            <Check className="size-4 text-primary" />
                        )}
                    </div>
                </button>
            ))}
        </div>
    );
}
