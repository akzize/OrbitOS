import { useSyncExternalStore } from 'react';

export const palettes = ['paper', 'sand', 'ink'] as const;

export type Palette = (typeof palettes)[number];

export type UsePaletteReturn = {
    readonly palette: Palette;
    readonly updatePalette: (palette: Palette) => void;
};

const defaultPalette: Palette = 'paper';
const listeners = new Set<() => void>();
let currentPalette: Palette = defaultPalette;

const isPalette = (value: string | null): value is Palette => {
    return palettes.includes(value as Palette);
};

const getStoredPalette = (): Palette => {
    if (typeof window === 'undefined') {
        return defaultPalette;
    }

    const stored = localStorage.getItem('palette');

    return isPalette(stored) ? stored : defaultPalette;
};

const applyPalette = (palette: Palette): void => {
    if (typeof document === 'undefined') {
        return;
    }

    document.documentElement.dataset.palette = palette;
};

const subscribe = (callback: () => void) => {
    listeners.add(callback);

    return () => listeners.delete(callback);
};

export function initializePalette(): void {
    if (typeof window === 'undefined') {
        return;
    }

    currentPalette = getStoredPalette();
    applyPalette(currentPalette);
}

export function usePalette(): UsePaletteReturn {
    const palette: Palette = useSyncExternalStore(
        subscribe,
        () => currentPalette,
        () => defaultPalette,
    );

    const updatePalette = (next: Palette): void => {
        currentPalette = next;

        // Store in localStorage for client-side persistence...
        localStorage.setItem('palette', next);

        // Store in cookie so the server renders the right palette...
        document.cookie = `palette=${next};path=/;max-age=${365 * 24 * 60 * 60};SameSite=Lax`;

        applyPalette(next);
        listeners.forEach((listener) => listener());
    };

    return { palette, updatePalette } as const;
}
