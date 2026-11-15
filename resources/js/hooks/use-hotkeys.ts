import { useEffect, useRef } from 'react';

export type Hotkeys = Record<string, (event: KeyboardEvent) => void>;

const isTyping = (target: EventTarget | null): boolean => {
    if (!(target instanceof HTMLElement)) {
        return false;
    }

    return (
        target.isContentEditable ||
        ['INPUT', 'TEXTAREA', 'SELECT'].includes(target.tagName)
    );
};

const hasOpenOverlay = (): boolean => {
    return (
        document.querySelector(
            '[role="dialog"], [role="menu"], [role="listbox"]',
        ) !== null
    );
};

const describe = (event: KeyboardEvent): string => {
    const key = event.key === ' ' ? 'space' : event.key.toLowerCase();

    return [
        event.ctrlKey || event.metaKey ? 'ctrl' : null,
        event.shiftKey ? 'shift' : null,
        key,
    ]
        .filter(Boolean)
        .join('+');
};

/**
 * Bind page-level keyboard shortcuts, e.g. `{ j: next, 'ctrl+enter': complete }`.
 * Shortcuts never fire while the user is typing or while a dialog or menu is open.
 */
export function useHotkeys(hotkeys: Hotkeys): void {
    const latest = useRef(hotkeys);

    useEffect(() => {
        latest.current = hotkeys;
    });

    useEffect(() => {
        const onKeyDown = (event: KeyboardEvent): void => {
            if (event.altKey || isTyping(event.target) || hasOpenOverlay()) {
                return;
            }

            const handler = latest.current[describe(event)];

            if (handler) {
                event.preventDefault();
                handler(event);
            }
        };

        document.addEventListener('keydown', onKeyDown);

        return () => document.removeEventListener('keydown', onKeyDown);
    }, []);
}
