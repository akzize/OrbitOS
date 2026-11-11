# DESIGN.md — Orbit

The look and feel of Orbit: colors, type, motion, cursors. Structure and features live in [PROJECT.md](PROJECT.md); this file only says how things should _feel_.

The source of truth for every value below is [resources/css/app.css](resources/css/app.css). If the two disagree, the CSS wins and this file is out of date.

---

## 1. The feeling

Orbit should feel like a quiet document, not a dashboard. The reference is Notion's calm, with Linear's density for lists.

| Rule                  | In practice                                                                                                               |
| --------------------- | ------------------------------------------------------------------------------------------------------------------------- |
| **Content first**     | Chrome is nearly invisible: no heavy borders, no card shadows on the page, no colored bars.                               |
| **Warm, not grey**    | Neutrals lean slightly warm or cool depending on the palette. Never pure black text on pure white.                        |
| **Hover reveals**     | Controls (drag handles, `+`, `⋯`, row actions) are hidden until the row is hovered or focused.                            |
| **One accent**        | A single accent color per palette, used for primary actions, links, focus rings and selection. Nothing else is saturated. |
| **Fast and flat**     | Things appear quickly and settle. No bounce, no overshoot, no long fades.                                                 |
| **Inline everything** | Click text to edit it. No "Edit" screens, no Save buttons.                                                                |

---

## 2. Themes

Two independent switches, both in **Settings → Appearance**:

- **Appearance:** light / dark / system (the `dark` class on `<html>`).
- **Palette:** Paper / Sand / Ink (the `data-palette` attribute on `<html>`).

That gives six combinations. Both choices are stored in a cookie and `localStorage` and applied before first paint, so there is no flash.

### 2.1 Paper (default)

Notion's neutral: white page, warm charcoal text, blue accent.

| Token                               | Light     | Dark      |
| ----------------------------------- | --------- | --------- |
| Page `--background`                 | `#ffffff` | `#191919` |
| Text `--foreground`                 | `#37352f` | `#d4d4d4` |
| Sidebar `--sidebar`                 | `#f7f7f5` | `#202020` |
| Hover / muted `--accent`            | `#efefed` | `#2c2c2c` |
| Secondary text `--muted-foreground` | `#787774` | `#9b9b9b` |
| Border `--border`                   | `#e9e9e7` | `#2f2f2f` |
| Accent `--primary`                  | `#2383e2` | `#2383e2` |

### 2.2 Sand

Warm paper and ink for long writing sessions: cream page, brown text, terracotta accent.

| Token          | Light     | Dark      |
| -------------- | --------- | --------- |
| Page           | `#fbf8f1` | `#1f1b17` |
| Text           | `#433a2e` | `#e0d7c8` |
| Sidebar        | `#f3eee2` | `#26211c` |
| Hover / muted  | `#ede7d9` | `#322b24` |
| Secondary text | `#857a68` | `#a3978a` |
| Border         | `#e4dccb` | `#383028` |
| Accent         | `#a9552f` | `#d98a5f` |

### 2.3 Ink

Cool and focused: blue-tinted slate, indigo accent.

| Token          | Light     | Dark      |
| -------------- | --------- | --------- |
| Page           | `#fbfcfe` | `#14161c` |
| Text           | `#1f2433` | `#d5d9e6` |
| Sidebar        | `#f2f4f9` | `#1a1d25` |
| Hover / muted  | `#e9ecf4` | `#262a36` |
| Secondary text | `#68708a` | `#8f96ad` |
| Border         | `#dfe3ee` | `#2a2e3b` |
| Accent         | `#5b5bd6` | `#8b8bf0` |

### 2.4 Semantic colors (same in every palette)

These carry meaning, so they do not change with the palette, only with light/dark.

| Use                              | Token                                                    | Utility                                       |
| -------------------------------- | -------------------------------------------------------- | --------------------------------------------- |
| Backlog                          | `--status-backlog` (grey)                                | `text-status-backlog`, `bg-status-backlog/15` |
| To do                            | `--status-todo` (slate)                                  | `text-status-todo`                            |
| In progress                      | `--status-progress` (blue)                               | `text-status-progress`                        |
| Waiting                          | `--status-waiting` (amber)                               | `text-status-waiting`                         |
| Review                           | `--status-review` (violet)                               | `text-status-review`                          |
| Done                             | `--status-done` (green)                                  | `text-status-done`                            |
| Cancelled                        | `--status-cancelled` (muted red)                         | `text-status-cancelled`                       |
| Due: late / today / soon / later | `--due-late`, `--due-today`, `--due-soon`, `--due-later` | `text-due-late` …                             |

Status and due pills are the color as text on the same color at 15% opacity (`bg-status-done/15 text-status-done`). No solid fills, no borders.

Each **space** has its own accent color (sidebar dot, chips, chart series). It is data, set per space, and is the only other saturated color allowed on screen.

### 2.5 Adding a palette

1. Add `[data-palette='name']` and `[data-palette='name'].dark` blocks in `app.css` defining the same variables as `:root`.
2. Add the name to `palettes` in [use-palette.ts](resources/js/hooks/use-palette.ts) and to `HandleAppearance::PALETTES`.
3. Add the two page background colors to the inline `<style>` in [app.blade.php](resources/views/app.blade.php).

Never hard-code a hex value in a component. Use the token utilities (`bg-background`, `text-muted-foreground`, `border-border`, `bg-accent`, `text-primary`).

---

## 3. Typography

| Role                         | Font           | Size / weight                       |
| ---------------------------- | -------------- | ----------------------------------- |
| UI text                      | Inter          | 14px / 400, line-height 1.5         |
| Editor body                  | Inter          | 16px / 400, line-height 1.6         |
| Page title                   | Inter          | 32–40px / 700, tight tracking       |
| H1 / H2 / H3 in editor       | Inter          | 30 / 24 / 20px, 600                 |
| Labels, meta, table headers  | Inter          | 12px / 500, `text-muted-foreground` |
| IDs, timers, code, durations | JetBrains Mono | 0.9em, tabular numbers              |

- Weights used: 400, 500, 600, 700. Nothing lighter.
- Secondary text uses `text-muted-foreground`, never opacity on the element.
- Numbers that change (timers, counts, totals) use `tabular-nums` so they don't jitter.

---

## 4. Shape and spacing

| Thing                                   | Value                                                                      |
| --------------------------------------- | -------------------------------------------------------------------------- |
| Spacing grid                            | 4px                                                                        |
| Row height (lists, sidebar, menu items) | 28–32px                                                                    |
| Radius: pills, rows, inputs             | 4–6px (`rounded-sm`, `rounded-md`)                                         |
| Radius: popovers, dialogs, cards        | 8px (`rounded-lg`)                                                         |
| Borders                                 | 1px `border-border`; prefer whitespace over a border                       |
| Shadows                                 | Only on floating layers (popover, menu, dialog, side peek): `shadow-float` |
| Editor column                           | max 720px, centered, generous side padding                                 |

Pages have no card around their content. A page is the background.

---

## 5. Motion

| Interaction                          | Animation                                           | Duration | Easing        |
| ------------------------------------ | --------------------------------------------------- | -------- | ------------- |
| Hover background on rows and buttons | background-color                                    | 80ms     | linear        |
| Popover, menu, tooltip open          | fade + scale 0.97 → 1 (`animate-pop-in`)            | 140ms    | `ease-notion` |
| Dialog open                          | fade + scale 0.97 → 1, overlay fade                 | 180ms    | `ease-notion` |
| Side peek open                       | slide in from right 24px + fade (`animate-peek-in`) | 200ms    | `ease-notion` |
| Page change                          | content fade + 4px rise (`animate-page-in`)         | 160ms    | `ease-notion` |
| Drag and drop                        | item lifts with `shadow-float`, others shift        | 150ms    | `ease-notion` |
| Checkbox, toggle                     | color only                                          | 100ms    | linear        |

`ease-notion` is `cubic-bezier(0.2, 0, 0, 1)`: fast start, soft landing, no overshoot.

Rules:

- Closing is faster than opening, or instant.
- Nothing animates longer than 200ms. Nothing bounces.
- Only `opacity` and `transform` are animated on layout-affecting elements.
- `prefers-reduced-motion` turns all of it off (handled globally in `app.css`).

---

## 6. Cursors

| Element                                                              | Cursor                                       |
| -------------------------------------------------------------------- | -------------------------------------------- |
| Buttons, links, tabs, menu items, checkboxes, sidebar rows           | `pointer`                                    |
| Editable text, titles, inline-editable cells                         | `text`                                       |
| Drag handles (`⋮⋮`), board cards, sidebar tree items while draggable | `grab`, `grabbing` while held                |
| Column and panel resize edges                                        | `col-resize`                                 |
| Disabled controls                                                    | `default` at 50% opacity (not `not-allowed`) |
| Plain page background and static text                                | `default`                                    |

Buttons get `pointer` globally in `app.css`. For drag handles and resizers add `data-drag-handle` or `data-resize-handle` and the cursor follows.

---

## 7. Details that sell it

- **Selection:** text selection is the accent at ~28% opacity, not the browser default.
- **Focus:** a 2px accent ring on keyboard focus only (`:focus-visible`), never on mouse click.
- **Scrollbars:** thin, track invisible, thumb `border` color, darker on hover.
- **Placeholders:** empty blocks and titles show muted placeholder text ("Untitled", "Type `/` for commands").
- **Icons:** lucide at 16px, stroke 1.75, `text-muted-foreground` until hovered. Emoji for spaces, projects and notes.
- **Empty states:** one muted line and a shortcut hint, no illustrations.
- **Toasts:** bottom-center, dark pill, one line, with Undo where it applies.
- **Keyboard hints:** shortcuts shown as small `<kbd>` chips in menus and tooltips.
