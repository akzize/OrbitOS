# PROJECT.md — Orbit

> **Orbit** *(working name, rename anytime)* — a personal work OS for tracking a day job and freelance work in one place: spaces, projects, tasks, daily reports, Notion-style notes, time tracking, dashboards, whiteboards and a command palette.

| | |
|---|---|
| **Owner / Product Owner** | Zakaria |
| **Document status** | v1.0 — Living spec |
| **Created** | 2026-11-11 |
| **Stack** | Laravel · Inertia · React · TypeScript · Tailwind · shadcn/ui · BlockNote · Excalidraw |
| **Primary user** | One person (me), multi-context: employee + freelancer |
| **Future clients** | Flutter mobile app via the same Laravel API |

---

## Table of contents

1. [Vision](#1-vision)
2. [Why not just Notion? (lessons learned)](#2-why-not-just-notion-lessons-learned)
3. [Goals and non-goals](#3-goals-and-non-goals)
4. [How I will use it (scenarios)](#4-how-i-will-use-it-scenarios)
5. [Core concepts and hierarchy](#5-core-concepts-and-hierarchy)
6. [Feature specifications](#6-feature-specifications)
7. [Automations and business rules](#7-automations-and-business-rules)
8. [UX / UI guidelines](#8-ux--ui-guidelines)
9. [Technical architecture](#9-technical-architecture)
10. [Data model](#10-data-model)
11. [Routes and API](#11-routes-and-api)
12. [Security, backups, performance](#12-security-backups-performance)
13. [Testing strategy](#13-testing-strategy)
14. [Deployment](#14-deployment)
15. [Roadmap](#15-roadmap)
16. [Success metrics](#16-success-metrics)
17. [Risks and mitigations](#17-risks-and-mitigations)
18. [Open questions](#18-open-questions)
19. [Appendices](#19-appendices)

---

## 1. Vision

**One calm place where I plan, do, log and review all my work — and where the app does the bookkeeping for me.**

Every day I should be able to:

1. Open the app and **immediately see what matters today** across my job and my freelance clients.
2. **Work** on tasks with a timer running and notes written in a Notion-like editor.
3. **Close the day in under 3 minutes**: the daily report is already pre-filled with what I finished, what moved, and how long it took.
4. At the end of the week/month, **generate a summary** I can send to my manager or turn into an invoice for a client — without rewriting anything.

### Product principles

| # | Principle | What it means in practice |
|---|---|---|
| P1 | **Capture is instant** | `Ctrl+K` / `Q` from anywhere creates a task or note in < 2 seconds. |
| P2 | **The app links things, not me** | Finishing a task auto-links it to today's report. Timers auto-attach to tasks. Reports auto-create. |
| P3 | **One source of truth** | Status lives on tasks. Reports *show* tasks; they never duplicate status. |
| P4 | **Writing feels like Notion** | Block editor, `/` commands, drag handles, autosave, no Save buttons. |
| P5 | **Keyboard first, mouse friendly** | Every main action has a shortcut; everything is still clickable. |
| P6 | **No artificial limits** | Unlimited charts, dashboards, views, projects. It's my server. |
| P7 | **My data is portable** | Everything exports to Markdown / CSV / PDF / JSON. Daily DB backups. |
| P8 | **Build small, use daily** | Ship an MVP I use every day before adding fancy features. |

---

## 2. Why not just Notion? (lessons learned)

My Notion "Work Dashboard" (Reports + Master Tasks) taught me what breaks:

| Problem in Notion | Root cause | How Orbit solves it |
|---|---|---|
| 36 reports show "No tasks set up" | Linking tasks to reports was manual | Auto-link on status change, timer use, or edit (§7.1) |
| Every task stuck on "Not started / Low" | Template defaults never changed; updating status was friction | No default priority; one-key status change; stale-task nudges (§7.4) |
| "Today is July 20" frozen for months | Static date mentions | Live "Today" everywhere, computed server-side |
| Free plan: 1 chart only | Plan limits | Unlimited charts with Recharts |
| Report titles like "@Last Friday" | Relative date mentions in titles | Reports are identified by date; titles generated |
| Report had its own "Status" never updated | Duplicated state | Report status is computed from tasks |
| Hard to see deployments | No place for them | Releases/deployments log (§6.12) |
| Work + freelance mixed or separate workspaces | No multi-context model | **Spaces** with a unified "All spaces" view |

---

## 3. Goals and non-goals

### Goals (v1.0)

- G1. Manage **multiple spaces** (e.g. *ANEF — day job*, *Freelance*, *Personal/Learning*).
- G2. Manage **projects** inside spaces, each with tasks, notes, reports, boards.
- G3. **Daily reports** auto-generated and Notion-like editable, per day, aggregating all spaces.
- G4. **Notion-style editor** (BlockNote) for reports, notes, and task descriptions; Markdown import/export.
- G5. **Views**: table, board (kanban), calendar, timeline, list — with saved filters.
- G6. **Dashboards** with KPI cards and charts (global, per space, per project).
- G7. **Time tracking**: timer + manual entries, billable flag, timesheets.
- G8. **Freelance tools**: clients, rates, time → invoice, payment status.
- G9. **Command palette** + full keyboard shortcuts + global search.
- G10. **Whiteboards** (Excalidraw) attached to projects/tasks.
- G11. **Import from Notion** (CSV export) and **export** everything.
- G12. Weekly review + auto-generated summaries (Markdown/PDF).

### Non-goals (for now)

- ✗ Real-time multi-user collaboration (single user first; schema allows `user_id` for later).
- ✗ Being a generic Notion clone (no arbitrary databases/formula language in v1).
- ✗ Native desktop app (PWA is enough).
- ✗ Full accounting (taxes, bookkeeping) — only invoices and payment status.
- ✗ Email client / chat.

---

## 4. How I will use it (scenarios)

### 4.1 Daily loop (day job)

| Time | Action | App behavior |
|---|---|---|
| 08:45 | Open app | **Today** page opens: today's report auto-created, carried-over tasks listed, overdue in red, meetings of the day. |
| 08:50 | Pick focus | Mark 3–5 tasks ⭐ *Focus today* (`F`). They pin at the top. |
| 09:00 | Start work | Press `T` on a task → timer starts. Task status auto → *In progress*. Task auto-links to today's report. |
| 11:30 | Meeting with DPANEF | `Ctrl+K` → "New meeting note" → notes + decisions + action items become tasks. |
| 14:00 | Deploy to server | `Ctrl+K` → "Log deployment" → version, environment, linked tasks. Report shows 🚀 *Deployed*. |
| 17:30 | Wrap up | **Wrap-up** dialog: done ✅ / still open / blockers / tomorrow plan. Pre-filled. 2–3 minutes. |

### 4.2 Freelance loop

- Client asks for a change → quick capture into **Freelance → Client X → Project Y**.
- Work with timer marked **billable** at the project's hourly rate.
- End of month → **Invoices → Generate from time entries** → review → PDF → mark *Sent* → later *Paid*.
- Dashboard shows **unbilled hours**, **revenue this month**, **overdue invoices**.

### 4.3 Weekly loop (Friday)

- **Weekly review** page auto-generated: tasks done per project, hours per space/project, blockers that repeated, deployments, next week's plan.
- One click → export as Markdown/PDF to send to manager.

### 4.4 Monthly / period loop

- **Period report** (e.g. "Période : du 06/07/2026 au 17/07/2026") generated for any date range: accomplishments grouped by module, hours, deployments. Replaces manual internship/period reports.

---

## 5. Core concepts and hierarchy

```
Orbit (my account)
│
├── Inbox                      ← quick captures without a home yet
├── Today                      ← computed view across all spaces
├── Daily Reports              ← one per day (global), sections per space
│
├── Space: ANEF (day job)
│   ├── Project: Repression dashboard
│   │   ├── Tasks (with subtasks, time entries, notes)
│   │   ├── Notes / Docs (nested pages)
│   │   ├── Whiteboards
│   │   └── Deployments
│   ├── Project: Performance dashboard
│   └── Meetings
│
├── Space: Freelance
│   ├── Clients
│   │   └── Client X
│   │       └── Project: E-commerce site  (rate: 250 MAD/h)
│   └── Invoices
│
└── Space: Learning / Personal
    └── Project: Flutter course
```

### Glossary

| Term | Definition |
|---|---|
| **Space** | Top-level context with its own color, statuses, modules, default rate. Ex: ANEF, Freelance. |
| **Project** | A body of work inside a space. Has status, dates, optional client and rate. |
| **Task** | Unit of work. Belongs to a project (or to a space's "No project", or Inbox). |
| **Module** | Sub-area inside a space/project (ex: PV, TAJ, Zones/Forêts, Contrats). Used for grouping and reports. |
| **Daily report** | The page for one calendar day. Auto-created. Contains a rich-text log + auto-computed task sections. |
| **Note / Doc** | Free-form Notion-like page. Can be nested, linked to a project/task. |
| **Time entry** | A time span (start/end or duration) linked to a task/project, optionally billable. |
| **Board** | Excalidraw whiteboard attached to a space/project/task. |
| **Deployment** | A logged release of an app to an environment, linked to tasks. |
| **View** | Saved way to show tasks (table/board/calendar/timeline/list) with filters/sorts/grouping. |
| **Widget** | A dashboard block: KPI card, chart, list, or embedded view. |

---

## 6. Feature specifications

Priority tags: **[MVP]** must be in v0.1 · **[V1]** by v1.0 · **[LATER]** nice to have.

### 6.1 Spaces [MVP]

**Fields:** name, slug, icon (emoji), color, description, default hourly rate (nullable), currency, archived_at, position.

**Per-space settings:**
- Task **statuses** (ordered, each with a *category*: `backlog | todo | in_progress | waiting | done | cancelled`). Default set: *Backlog, To do, In progress, Waiting, Review, Done, Cancelled*.
- Task **types** (default: Bug 🐞, Feature ✨, Refactor 🔧, Chore 🧹, Research 🔎, Meeting 🗣️).
- **Modules** list (free tags with color).
- Working hours (for "hours this week" targets), e.g. 40 h/week for ANEF.

**User stories:**
- As me, I can switch space with `G` then `1..9` or from the sidebar.
- As me, I can pick **"All spaces"** to see a unified Today/Dashboard.
- Archiving a space hides it everywhere but keeps data and reports.

**Acceptance:** creating a space seeds default statuses/types; deleting requires typing the space name and is soft-delete.

### 6.2 Projects [MVP]

**Fields:** space, client (nullable), name, key (short code like `REP`, used for task IDs `REP-42`), icon, color, status (`planned | active | on_hold | done | archived`), description (rich), start_date, due_date, hourly_rate (overrides space), budget_hours (nullable), budget_amount (nullable), repository_url, production_url, staging_url.

**Project page tabs:**
1. **Overview** — description (editor), KPIs (open/done/overdue tasks, hours, budget used %), recent activity, links (repo, prod, staging).
2. **Tasks** — saved views (Table / Board / Calendar / Timeline / List).
3. **Notes** — nested docs tree.
4. **Boards** — whiteboards list.
5. **Time** — entries list + chart; billable vs non-billable.
6. **Deployments** — release log.
7. **Reports** — filtered daily reports where this project had activity + "Generate period report".

**Budget alert:** when tracked hours ≥ 80% of `budget_hours` → orange badge; ≥ 100% → red + notification.

### 6.3 Tasks [MVP]

**Fields**

| Field | Type | Notes |
|---|---|---|
| `number` | int | Per-project sequence → `REP-42` |
| `title` | string | Short. Long details go in description. |
| `description` | BlockNote JSON + Markdown mirror | Notion-like page body |
| `status_id` | FK | From space statuses |
| `priority` | enum nullable | `urgent, high, medium, low` — **no default** |
| `type_id` | FK nullable | Bug/Feature/... (multi via pivot if needed: `task_type` pivot) |
| `module_ids` | pivot | Many modules |
| `tags` | pivot | Global tags |
| `start_date` | date nullable | |
| `due_date` | date nullable | |
| `done_at` | datetime nullable | Auto-set (§7.2) |
| `estimate_minutes` | int nullable | |
| `next_action` | string nullable | One line: "what's the very next step" |
| `waiting_on` | string nullable | Person/thing blocking (e.g. "Mr. Mohammed validation") |
| `is_focus` | date nullable | Date it was marked focus (focus is per-day) |
| `parent_id` | FK nullable | Subtasks |
| `recurrence_rule` | string nullable | RRULE (daily, weekly on Mon/Fri, monthly…) |
| `position` | float | Manual ordering in boards/lists |
| `archived_at` | datetime nullable | |

**Relations:** project, space, time entries, daily reports (pivot with per-day note), deployments (pivot), notes (backlinks), blocked_by / blocks (dependencies), attachments, comments/activity.

**Task page (side peek + full page):**
- Header: ID, title (inline editable), property pills (status, priority, type, modules, dates, estimate, focus ⭐).
- Big buttons: ▶ Start timer · ✅ Done · ⏸ Waiting.
- Body: BlockNote editor (description).
- Checklist (subtasks) with progress `3/5`.
- Sidebar: time tracked (total/today), linked reports (dates), deployments, dependencies, activity log.

**Quick actions (keyboard, on a selected task):**

| Key | Action |
|---|---|
| `Space` | Open side peek |
| `S` | Change status |
| `P` | Change priority |
| `D` | Set due date |
| `T` | Start/stop timer |
| `F` | Toggle focus today |
| `Ctrl+Enter` | Mark done |
| `M` | Move to project |
| `L` | Add label/module |
| `Del` | Archive (undo toast 10 s) |

**Recurring tasks [V1]:** when a recurring task is completed, the next occurrence is generated with the next date; history kept.

**Stale task nudge [V1]:** tasks *In progress* with no update for 5 days or overdue > 3 days appear in a "Needs attention" widget.

### 6.4 Daily reports [MVP]

**Concept:** exactly **one report per calendar day** (global, all spaces). It has an editable rich-text body + **auto sections** computed from data.

**Auto-creation:** on first app open of the day (and by scheduler at 06:00), today's report is created from the **report template**. Weekends optional (setting).

**Report page layout:**

```
📅 Thursday 15 October 2026                    [Day status: 🔵 In progress]  [⏱ 6h 40m]
─────────────────────────────────────────────────────────────────────────────
🎯 Focus today          (tasks marked ⭐ for this date)
✅ Done today           (auto: tasks with done_at = today)
🔄 Worked on            (auto: tasks with time entries or edits today, not done)
🆕 Created today        (auto)
🚀 Deployments          (auto)
🗣️ Meetings             (auto: meeting notes dated today)
⏱ Time breakdown        (auto: per space/project mini bar)
─────────────────────────────────────────────────────────────────────────────
📝 Work log & notes     (BlockNote editor — free writing)
⛔ Blockers             (BlockNote section; blockers also roll up weekly)
🔜 Plan for tomorrow    (checklist → items can be turned into tasks)
😊 Energy               (1–5)   💬 One-line summary
```

**Space sections:** auto sections can be filtered by space (tabs: *All · ANEF · Freelance · ...*). Export can target a single space (manager only sees ANEF).

**Computed fields:**
- `tasks_done_count`, `tasks_worked_count`, `minutes_tracked`, `day_status`:
  - ⚪ *Empty* — no linked activity
  - 🟠 *Nothing closed* — activity but 0 done
  - 🔵 *In progress* — some done, focus tasks remaining
  - 🟢 *All focus done* — every focus task done

**Wrap-up flow [MVP]:** button "Wrap up day" (`Ctrl+Shift+W`):
1. Shows focus tasks not done → for each: *carry to tomorrow* / *unfocus* / *mark done*.
2. Asks for blockers (pre-filled from tasks with `waiting_on`).
3. Asks one-line summary + energy.
4. Creates tomorrow's report (if not exists) with carried focus tasks and the "plan for tomorrow" items.

**Report templates [V1]:** editable BlockNote template; variables `{{date}}`, `{{weekday}}`, `{{space}}`.

**Navigation:** `[` previous day, `]` next day, `G R` go to today's report; calendar picker; heatmap of activity (like GitHub).

### 6.5 Notes / Docs [MVP]

- Notion-like pages with the BlockNote editor.
- **Nested pages** (tree in sidebar under a space/project), drag to reorder/reparent.
- Fields: title, icon, cover (optional), space, project (nullable), parent_id, is_pinned, is_template, content JSON, content_md.
- **Mentions:** `@` mentions tasks (`@REP-42`), notes, dates (`@today` resolves to fixed date *at insertion*, displayed absolute), projects.
- **Backlinks** panel: "Mentioned in…".
- **Templates [V1]:** meeting note, spec, bug report, client brief, retrospective.
- **Meeting notes** are notes with `type = meeting`, `meeting_at`, attendees (free text), and an **Action items** block where each checkbox can be converted into a task in one click.

### 6.6 Editor specification [MVP]

**Library:** BlockNote (React, built on Tiptap/ProseMirror).

**Required features:**

| Feature | Detail |
|---|---|
| Slash menu `/` | Heading 1–3, text, bullet, numbered, checklist, toggle, quote, callout, divider, code block (with language), table, image, file, embed (YouTube/link), **task embed**, **task list (query)**, mermaid diagram [LATER], whiteboard embed [V1] |
| Formatting toolbar | Appears on selection: bold, italic, underline, strike, code, link, color/highlight |
| Drag handles | Reorder blocks; `⋮⋮` handle menu: turn into, duplicate, delete, color |
| Markdown shortcuts | `#`, `##`, `-`, `1.`, `[]`, `>`, ``` ``` ```, `**bold**`, `` `code` `` |
| Paste | Markdown paste → blocks; image paste → upload to storage |
| Mentions | `@` tasks/notes/projects/dates |
| Custom blocks | **Callout** (emoji + color), **Task embed** (live status pill), **Task query** (inline mini-table: e.g. "open bugs in REP") |
| Autosave | Debounced 800 ms; saving indicator "Saved · 2s ago"; conflict-safe via `updated_at` version check |
| Export | Markdown, HTML, PDF (server-side) |
| Import | Paste/upload `.md` file |
| Code | Syntax highlighting (Shiki or lowlight) — important for dev notes |
| Undo/redo | `Ctrl+Z / Ctrl+Shift+Z` |

**Storage strategy:**
- `content` (JSON — BlockNote blocks) = source of truth.
- `content_md` (TEXT — Markdown export) = used for search, summaries, exports, and the future mobile app.
- `content_text` (TEXT — plain) = full-text search index.

### 6.7 Views [MVP: table, board · V1: calendar, timeline, list]

| View | Details |
|---|---|
| **Table** | TanStack Table; inline editing of all properties; column show/hide/resize/reorder; sticky header; group by (status, priority, project, module, type, due week); column footers (count, sum of hours, % done) |
| **Board** | dnd-kit; columns = status (default) or priority/module/project; swimlanes (sub-group) by type or project; card shows ID, title, priority, due label, modules, timer indicator, checklist progress; WIP limit per column (optional, warning) |
| **Calendar** | Month/week; tasks by due date (or start→due span); drag to reschedule; also shows reports and deployments as markers |
| **Timeline** | Gantt-like bars start→due; drag edges; dependencies arrows [LATER] |
| **List** | Compact, keyboard-optimized (like Linear) |

**Saved views:** name, icon, type, filters (JSON), sorts, grouping, visible columns, scope (global / space / project). Views appear as tabs.

**Filter builder:** property + operator + value; AND/OR groups. Relative dates: `today`, `yesterday`, `this_week`, `last_week`, `this_month`, `next_7_days`, `overdue`.

**Built-in views (seeded):**
- 🎯 **Today** — focus today ∪ due today ∪ in progress
- 🔴 **Overdue** — due < today and not done
- 📥 **Inbox** — no project
- ⏳ **Waiting** — status category `waiting` or `waiting_on` not empty
- ✅ **Done this week**
- 🐞 **Open bugs**
- 🧊 **Backlog**

### 6.8 Dashboards [MVP: home dashboard · V1: custom dashboards]

**Home dashboard (All spaces / per space switcher):**

Row 1 — KPI cards:

| KPI | Definition |
|---|---|
| Overdue | count(tasks where due_date < today and status.category not in [done, cancelled]) |
| Due today | count(due_date = today, not done) |
| In progress | count(status.category = in_progress) |
| Done this week | count(done_at in current ISO week) |
| Hours today / this week | sum(time_entries.duration) in range, vs target (progress ring) |
| Unbilled (Freelance) | sum(billable entries not invoiced) × rate |
| Revenue this month | sum(invoices paid in month) |
| Streak | consecutive working days with ≥ 1 report entry or done task |

Row 2 — Charts (Recharts):
- Tasks completed per day (last 30 days) — column chart.
- Hours per project this week — horizontal bar.
- Work by type (Bug/Feature/Refactor) — donut.
- Created vs completed (last 8 weeks) — line chart (shows if backlog grows).

Row 3 — Lists:
- Today / Focus list.
- Needs attention (stale + overdue).
- Upcoming deadlines (next 7 days).
- Recent deployments.
- Activity heatmap (365 days).

**Custom dashboards [V1]:** grid layout (react-grid-layout), add widgets: KPI, chart (choose metric + group by + range), task view (embed saved view), note embed, timer, text block. Saved as JSON per dashboard.

### 6.9 Charts catalog [V1]

| Chart | Type | Data |
|---|---|---|
| Throughput | Column | done tasks / day or week |
| Created vs done | Line ×2 | weekly |
| Cumulative flow | Stacked area | count per status category per day (needs daily snapshot job) |
| Cycle time | Histogram / box | done_at − first in_progress_at, per task |
| Hours by project | Bar | time entries |
| Hours by module | Donut | time entries via task modules |
| Billable vs non-billable | Stacked bar | per week |
| Estimate accuracy | Scatter | estimate_minutes vs tracked minutes |
| Revenue | Column | invoices paid per month |
| Energy vs output | Line + bar | report energy vs tasks done |
| Activity heatmap | Calendar heatmap | done + minutes per day |

### 6.10 Time tracking [MVP: timer + manual · V1: timesheet, idle, pomodoro]

**Rules:**
- **One running timer** at a time; starting a new one stops the previous one.
- Timer can be on a task (preferred) or on a project only.
- Starting a timer on a task: task status → first `in_progress` status if it was in `backlog/todo`; task linked to today's report.
- Global **timer bar** in the top bar: task ID, title, elapsed, ⏸/⏹; also in browser tab title (`⏱ 01:23 · REP-42`).
- Timer survives refresh/browser close (stored server-side with `started_at`).
- **Manual entry:** date, start/end *or* duration (`1h30`, `90m`, `1.5`), task/project, description, billable.
- **Billable:** default from space/project (Freelance = billable, ANEF = not).
- **Rounding** (setting, for invoices only): none / 5 / 15 / 30 min.
- **Midnight crossing:** entries split per day for reporting.
- **Forgotten timer:** if running > 10 h → warning notification; on stop, offer "adjust end time".

**Timesheet view [V1]:** week grid (rows = tasks/projects, columns = days), editable cells, totals per day/row, "copy last week rows".

**Idle detection [LATER]:** if tab inactive > 15 min while timer runs → on return: "Keep / discard idle time".

**Pomodoro [LATER]:** optional 25/5 mode with notifications.

### 6.11 Freelance: clients, rates, invoices [V1]

**Clients:** name, company, email, phone, address, country, tax/ICE number, currency, default rate, notes (editor), status (`lead | active | past`).

**Rates priority:** task override (rare) → project rate → client rate → space default.

**Invoices:**
- Number format `INV-{YYYY}-{seq}` (configurable).
- Fields: client, project(s), issue_date, due_date, currency, status (`draft | sent | paid | overdue | cancelled`), notes, payment terms, tax rate (optional), discount.
- **Generate from time:** pick client + date range → lists unbilled billable entries grouped by project/task → choose grouping on invoice (per task / per day / single line) → creates lines; entries get `invoice_id` (locked from editing).
- Manual lines allowed (fixed-price items).
- **PDF** with my details/logo (Browsershot or DomPDF), French/English template.
- Status automation: `sent` + `due_date < today` → `overdue`.
- Dashboard: unbilled amount, outstanding, paid this month/year.

**Quotes/estimates [LATER]:** same structure as invoices, convertible to project + invoice.

**Expenses [LATER]:** simple log per project (hosting, domains) to see profit per client.

### 6.12 Deployments / releases log [V1]

**Fields:** project, version/tag, environment (`local | staging | production`), deployed_at, status (`success | failed | rolled_back`), notes (editor), commit hash/URL, linked tasks (pivot).

- Quick log from command palette: "Log deployment".
- Shown in daily report, project tab, calendar, dashboard "Recent deployments".
- Answering "when did the zone ↔ forêt fix go live?" = open task → Deployments section.
- **[LATER]** webhook endpoint so a deploy script/GitHub Action posts deployments automatically.

### 6.13 Meetings [V1]

Meeting = note with `type = meeting`: date/time, attendees (text chips), agenda, notes, **decisions**, **action items** (→ tasks with one click, auto-linked to meeting). Weekly review lists decisions of the week.

### 6.14 Whiteboards (Excalidraw) [V1]

- Library: `@excalidraw/excalidraw` (React component, MIT).
- Board fields: title, space, project/task (nullable), scene JSON (elements, appState, files), thumbnail (PNG generated on save).
- Autosave debounced 2 s; images in board stored as files (not base64 in JSON when large).
- Embed a board in a note/report via `/whiteboard` block (shows thumbnail; click to open full screen).
- Export PNG/SVG.
- Use cases: architecture sketches, DB diagrams, flows for ANEF modules, client wireframes.

### 6.15 Command palette [MVP]

Library: `cmdk`. Open with `Ctrl+K` (also `Cmd+K`).

**Modes:**
- Default: mixed search (tasks, projects, notes, reports, clients) + commands.
- Prefix `>` commands only · `#` tasks · `@` projects · `/` notes · `?` help.

**Commands (initial set):**

| Command | Shortcut |
|---|---|
| New task | `C` |
| Quick capture to Inbox | `Q` |
| New note | `N` |
| Open today's report | `G R` |
| Go to Today | `G T` |
| Go to Dashboard | `G D` |
| Go to Inbox | `G I` |
| Switch space | `G S` |
| Start timer on… | `T` |
| Stop timer | `Shift+T` |
| Log time manually | `Shift+L` |
| Log deployment | — |
| New meeting note | — |
| New whiteboard | — |
| Wrap up day | `Ctrl+Shift+W` |
| Generate weekly review | — |
| Generate invoice | — |
| Toggle theme | — |
| Toggle sidebar | `Ctrl+\` |
| Search everything | `Ctrl+K` / `/` |

**Smart parsing in "New task" [V1]:**
`Fix zone forêt relation #REP !high ^fri @zones ~2h` → project REP, priority high, due Friday, module zones, estimate 2h.

| Token | Meaning |
|---|---|
| `#KEY` | project |
| `!urgent/high/medium/low` | priority |
| `^today/tomorrow/fri/2026-11-20` | due date |
| `@module` | module |
| `~2h / ~30m` | estimate |
| `*` | focus today |

**Recent & frecency:** palette shows recent items first; ranking by frequency + recency.

### 6.16 Inbox & quick capture [MVP]

- `Q` anywhere → small modal: title (+ smart tokens) → saved to Inbox (no project).
- Inbox view: process items with keys: `M` move to project, `Del` archive, `Enter` open.
- **[LATER]** capture via email/Telegram bot/API token, browser bookmarklet.

### 6.17 Search [MVP basic · V1 full]

- MVP: MySQL/Postgres full-text on titles + `content_text`.
- V1: **Laravel Scout + Meilisearch** (typo-tolerant, instant) across tasks, notes, reports, clients, invoices.
- Filters in search: type, space, project, date range.
- Results highlight matches.

### 6.18 Weekly review & summaries [V1]

**Weekly review page** (auto-generated Friday 16:00 or on demand):

1. Numbers: tasks done, hours (per space/project), deployments, average energy.
2. Done this week — grouped by project → module.
3. Still in progress / carried over.
4. Blockers this week (from reports + `waiting_on`) — repeated blockers highlighted.
5. Decisions from meetings.
6. Next week focus (editable checklist → tasks).
7. Reflection (editor): what went well / what to improve.

**Period report generator:** any date range + space filter → Markdown/PDF in French or English, ready to send to manager. Template-based (Blade → Markdown → PDF).

**AI summary [LATER, optional]:** button "Summarize with AI" sends the week's Markdown to the Claude API (own API key in settings) → returns a short narrative summary + risks. Always editable; never auto-sent.

### 6.19 Notifications & reminders [V1]

- In-app notification center (bell).
- Browser push (PWA) [LATER].
- Triggers: task due today (08:30), overdue digest, timer running > 10 h, invoice overdue, budget 80/100%, weekly review ready, no report activity by 18:00 on a working day ("Wrap up your day?").
- Quiet hours setting.

### 6.20 Import / export [MVP: Notion CSV import · V1: everything else]

**Import from Notion (CSV + Markdown export ZIP):**
- Upload ZIP → parse `Master Tasks*.csv` and `Daily Reports*.csv` + page `.md` files.
- Mapping wizard: Notion column → Orbit field (pre-filled, see Appendix A).
- Status mapping (e.g. *Not started → To do*, *In progress → In progress*, *Done → Done*).
- Relations: Notion's "Daily Report" column holds report titles → matched by date.
- Page bodies `.md` → converted to BlockNote JSON (Markdown → blocks) and stored.
- Dry-run preview with counts and warnings before committing.

**Export:**
- Any note/report/task → Markdown, PDF.
- Any view → CSV.
- Full account export → ZIP (JSON per table + Markdown files + attachments).
- Invoices → PDF.

### 6.21 Settings [MVP minimal]

Profile, timezone (Africa/Casablanca), week start (Monday), working days, theme, language (EN/FR), date format (DD/MM/YYYY), currency defaults, invoice details (name, address, ICE/IF, bank info, logo), rounding rules, backups, API tokens (for future Flutter app), danger zone.

---

## 7. Automations and business rules

### 7.1 Auto-linking tasks to daily reports

A task is linked to **today's report** (`report_task` pivot, with `reason`) when any of these happen today:

| Trigger | reason |
|---|---|
| Status changes | `status_changed` |
| Marked done | `completed` |
| Timer started/entry logged | `time_logged` |
| Marked focus | `focus` |
| Created | `created` |
| Description edited (> 20 chars changed) | `edited` |

- Link is idempotent (unique `report_id + task_id`); reasons accumulate in a JSON array.
- Implemented with model observers/events → `LinkTaskToTodayReport` listener.

### 7.2 Status side effects

- Category → `done`: set `done_at = now()`, stop running timer on this task, check off as done in today's report, check parent task completion (if all subtasks done → prompt to complete parent).
- Category leaves `done`: clear `done_at`.
- First time → `in_progress`: set `started_at` (for cycle time).
- → `waiting`: prompt for `waiting_on`.

### 7.3 Carry-over

- Focus is per date (`task_focus` table: task_id, date).
- At wrap-up (or at first open next day if wrap-up skipped): unfinished focus tasks are proposed as tomorrow's focus (not silently).

### 7.4 Stale and overdue

- Scheduler daily 06:00: compute `needs_attention` (in_progress & `updated_at` < now − 5d, or overdue > 3d) → widget + digest notification.

### 7.5 Recurrence

- On completion of recurring task: create next occurrence (copy title, description, project, modules, estimate; new due date via RRULE). Link via `recurrence_parent_id`.

### 7.6 Daily snapshot (for cumulative flow chart)

- Scheduler 23:55: insert row per space per status category count into `daily_snapshots`.

### 7.7 Invoices

- Billable entries with `invoice_id` cannot be edited/deleted (unless invoice is `draft` and the line is removed).
- Overdue status job runs daily.

### 7.8 Report auto-creation

- `EnsureTodayReport` middleware on authenticated web requests + scheduled job 06:00 (working days).

---

## 8. UX / UI guidelines

### 8.1 Layout

```
┌───────────────────────────────────────────────────────────────────────────┐
│ [≡] Orbit   [Space: ANEF ▾]     🔍 Search… (Ctrl+K)      ⏱ REP-42 01:23 ⏹ │  ← top bar
├──────────────┬────────────────────────────────────────────┬───────────────┤
│ 📥 Inbox  3  │                                            │               │
│ ☀️ Today     │            Main content                    │  Side peek    │
│ 📅 Reports   │   (view tabs: Table · Board · Calendar)    │  (task/note)  │
│ 📊 Dashboard │                                            │  slides in    │
│ ──────────── │                                            │  from right,  │
│ ANEF         │                                            │  Esc closes,  │
│  ▸ Repression│                                            │  ⤢ = full     │
│  ▸ Perf.     │                                            │     page      │
│ Freelance    │                                            │               │
│  ▸ Client X  │                                            │               │
│ ──────────── │                                            │               │
│ ⏱ Time       │                                            │               │
│ 🧾 Invoices  │                                            │               │
│ 🎨 Boards    │                                            │               │
│ ⚙️ Settings   │                                            │               │
└──────────────┴────────────────────────────────────────────┴───────────────┘
```

### 8.2 Visual style

- Look & feel: **Notion + Linear** — calm, dense but readable, lots of whitespace, subtle borders.
- **Dark mode first** (I use dark), light mode supported. Tokens via CSS variables (shadcn theme).
- Font: Inter (UI) + JetBrains Mono (code, IDs, timers).
- Colors: each space has an accent color used in sidebar dot, chips, charts.
- Status colors by category: backlog gray · todo slate · in_progress blue · waiting amber · review violet · done green · cancelled red-muted.
- Due labels: 🔴 late · 🟠 today · 🟡 ≤ 2 days · 🟢 later.
- Icons: lucide-react; emojis allowed for spaces/projects/notes.
- Motion: 150–200 ms transitions; no bouncing.

### 8.3 Interaction rules

- Everything editable inline; no "Edit" mode screens for simple properties.
- **Optimistic UI** for status/priority/date changes; rollback with toast on error.
- **Undo toast** (10 s) for archive/delete/move.
- Empty states always suggest the next action ("No tasks today — press `C` to add one").
- Side peek for tasks/notes by default; `Ctrl+Click` opens full page.
- Responsive down to 375 px (sidebar becomes drawer; board scrolls horizontally).
- Accessibility: focus rings, ARIA labels, keyboard reachable menus.

### 8.4 Keyboard map (global)

| Keys | Action |
|---|---|
| `Ctrl+K` | Command palette |
| `C` | New task |
| `Q` | Quick capture |
| `N` | New note |
| `G` then `T/R/D/I/S` | Go to Today / Report / Dashboard / Inbox / Spaces |
| `[` / `]` | Previous / next day (in reports) |
| `T` / `Shift+T` | Start / stop timer |
| `J` / `K` | Move down / up in lists |
| `Space` | Peek |
| `Esc` | Close peek / modal |
| `?` | Show shortcuts |

---
## 9. Technical architecture

### 9.1 Stack

| Layer | Choice | Why |
|---|---|---|
| Backend | **Laravel** (latest stable) | I know it; queues, scheduler, policies, events built in |
| Frontend bridge | **Inertia.js** (React adapter) | SPA feel without building a separate API for the web app |
| UI | **React + TypeScript** | Best ecosystem for Notion-like editors and boards |
| Starter | Laravel **React starter kit** (Inertia + TS + Tailwind + shadcn/ui) | Auth, layout, dark mode ready |
| Styling | **Tailwind CSS** + **shadcn/ui** (Radix primitives) | Clean Notion/Linear look, accessible components |
| Editor | **BlockNote** | Closest Notion experience out of the box |
| Whiteboard | **@excalidraw/excalidraw** | Hand-drawn boards, MIT, React component |
| Tables | **TanStack Table** | Headless, inline editing, grouping |
| Drag & drop | **dnd-kit** | Boards, sidebar tree, list reorder |
| Charts | **Recharts** | Simple, composable |
| Command palette | **cmdk** | Same lib shadcn's Command uses |
| Dates | **date-fns** (+ `date-fns-tz`) | Light, tree-shakable |
| Client state | Inertia props + **TanStack Query** for live widgets/autosave + **Zustand** for UI state (timer, peek, palette) | Keep it simple |
| Forms/validation | Inertia `useForm` + Laravel Form Requests; **Zod** on client for complex forms | |
| Layout grid (dashboards) | **react-grid-layout** | Custom dashboards |
| Database | **PostgreSQL** (preferred) or MySQL 8 | JSONB for editor content & filters; good full-text |
| Search | DB full-text (MVP) → **Laravel Scout + Meilisearch** (V1) | |
| Queue | Database driver (MVP) → Redis + Horizon (later) | PDFs, imports, summaries |
| Files | Laravel Storage (local disk → S3-compatible later) | Attachments, images, board files |
| PDF | **spatie/browsershot** (best fidelity) or **barryvdh/laravel-dompdf** (no Chrome needed) | Invoices, reports |
| Markdown | `league/commonmark` (server), BlockNote converters (client) | Exports, summaries |
| Activity log | **spatie/laravel-activitylog** | Task history panel |
| Backups | **spatie/laravel-backup** | Daily DB + files backup |
| Admin (optional) | **Filament** at `/admin` | Bulk edits, imports, data fixes |
| Tests | **Pest** (PHP) + **Vitest** + **Playwright** (E2E) | |
| Code quality | Laravel Pint, Larastan, ESLint, Prettier, TypeScript strict | |
| Type sharing | **spatie/laravel-data** + **spatie/laravel-typescript-transformer** | PHP DTOs → TS types for Inertia props |
| Routes in JS | **Ziggy** (or Wayfinder) | Typed route helpers |

### 9.2 High-level architecture

```
Browser (React SPA via Inertia)
  ├── Pages (Inertia)  ← server-driven navigation & props
  ├── TanStack Query   ← autosave, timer, widgets (JSON endpoints)
  └── Zustand          ← UI state (peek, palette, running timer)
        │
        ▼
Laravel
  ├── Http/Controllers/Web   → Inertia responses
  ├── Http/Controllers/Api   → JSON (autosave, widgets, future Flutter app via Sanctum)
  ├── Actions/               → single-purpose business actions (CompleteTask, StartTimer…)
  ├── Data/                  → DTOs (laravel-data) shared as TS types
  ├── Models/ + Observers    → auto-link, side effects
  ├── Events/Listeners       → TaskCompleted, TimerStarted, DeploymentLogged…
  ├── Jobs/                  → GeneratePdf, ImportNotion, WeeklyReview, Snapshot
  ├── Queries/               → dashboard metrics, view filter builder
  └── Console/Schedule       → daily report, stale check, snapshots, overdue invoices
        │
        ▼
PostgreSQL · Storage · Queue · (Meilisearch)
```

### 9.3 Folder structure

```
app/
  Actions/
    Tasks/        CreateTask.php, UpdateTaskStatus.php, CompleteTask.php, ParseQuickTask.php
    Reports/      EnsureReportForDate.php, WrapUpDay.php, LinkTaskToReport.php
    Time/         StartTimer.php, StopTimer.php, LogManualEntry.php
    Invoices/     GenerateInvoiceFromTime.php, RenderInvoicePdf.php
    Import/       ImportNotionExport.php
  Data/           TaskData.php, ReportData.php, ViewFilterData.php …
  Enums/          StatusCategory.php, Priority.php, ProjectStatus.php, InvoiceStatus.php
  Events/ Listeners/ Observers/ Jobs/ Policies/
  Http/
    Controllers/Web/   DashboardController, TodayController, ReportController, TaskController,
                       ProjectController, SpaceController, NoteController, BoardController,
                       TimeController, ClientController, InvoiceController, SettingsController
    Controllers/Api/   AutosaveController, TimerController, SearchController, WidgetController
    Middleware/        EnsureTodayReport.php, HandleInertiaRequests.php
    Requests/
  Models/
  Queries/         DashboardMetrics.php, TaskViewQuery.php
  Support/         Rrule.php, DurationParser.php, MarkdownConverter.php
resources/js/
  pages/           Today.tsx, Dashboard.tsx, Reports/Show.tsx, Projects/Show.tsx, Tasks/…, Notes/…,
                   Boards/…, Time/…, Clients/…, Invoices/…, Settings/…
  components/
    editor/        Editor.tsx, blocks/TaskEmbed.tsx, blocks/TaskQuery.tsx, blocks/Callout.tsx, slash-items.ts
    tasks/         TaskTable.tsx, TaskBoard.tsx, TaskCard.tsx, TaskPeek.tsx, PropertyPills/*
    views/         ViewTabs.tsx, FilterBuilder.tsx, CalendarView.tsx, TimelineView.tsx
    dashboard/     KpiCard.tsx, ChartWidget.tsx, Heatmap.tsx, WidgetGrid.tsx
    time/          TimerBar.tsx, ManualEntryDialog.tsx, Timesheet.tsx
    palette/       CommandPalette.tsx, commands.ts
    whiteboard/    Whiteboard.tsx
    layout/        AppSidebar.tsx, TopBar.tsx, SidePeek.tsx
    ui/            (shadcn components)
  hooks/           useAutosave.ts, useHotkeys.ts, useTimer.ts, usePeek.ts
  stores/          timerStore.ts, uiStore.ts
  lib/             duration.ts, dates.ts, filters.ts, markdown.ts
  types/           generated.d.ts (from laravel-data)
database/
  migrations/ seeders/ factories/
tests/
  Feature/ Unit/  e2e/ (Playwright)
```

### 9.4 Autosave pattern (editor & properties)

1. Editor `onChange` → debounce 800 ms → `PATCH /api/notes/{id}/content` with `{content, version}`.
2. Server compares `version` (int incremented on each save) → if mismatch → 409 with latest content → client shows "Changed elsewhere — reload / keep mine".
3. Server stores JSON, regenerates `content_md` and `content_text` (sync for small docs, queued for big ones).
4. UI indicator: *Saving…* → *Saved* (relative time).
5. `beforeunload` guard if a save is pending.

### 9.5 Timer implementation

- `time_entries` row with `started_at` and `ended_at = null` = running timer (unique partial index: one running per user).
- Client computes elapsed from `started_at` (server time offset corrected once at load).
- Stop → sets `ended_at`, computes `duration_seconds`.
- Shared via Inertia shared props (`runningTimer`) so the top bar always knows.

### 9.6 View filter engine

- Filters stored as JSON: `{ "op": "and", "rules": [ {"field":"due_date","operator":"before","value":"today"}, {"field":"status.category","operator":"not_in","value":["done","cancelled"]} ] }`.
- `TaskViewQuery` translates JSON → Eloquent query with a whitelist of fields/operators (no raw SQL from client).
- Relative date tokens resolved server-side in user timezone.

---

## 10. Data model

> All tables have `id` (bigint or ULID), `created_at`, `updated_at`. Most have `user_id` (FK users) for future multi-user. Soft deletes where marked **(SD)**.

### 10.1 Tables

**users** — name, email, password, timezone, locale, week_start, settings (jsonb)

**spaces (SD)** — user_id, name, slug, icon, color, description, default_hourly_rate (decimal 10,2 null), currency (char 3), billable_by_default (bool), weekly_hours_target (int null), position, archived_at

**statuses** — space_id, name, category (enum: backlog, todo, in_progress, waiting, review, done, cancelled), color, position, is_default (bool)

**task_types** — space_id, name, icon, color, position

**modules** — space_id, project_id (null = space-wide), name, color, position

**tags** — user_id, name, color

**clients (SD)** — user_id, name, company, email, phone, address, country, tax_id, currency, default_hourly_rate, status (lead/active/past), notes (jsonb), notes_md

**projects (SD)** — space_id, client_id (null), name, key (unique per user, 2–6 chars), icon, color, status, description (jsonb), description_md, start_date, due_date, hourly_rate (null), budget_hours (null), budget_amount (null), repository_url, production_url, staging_url, next_task_number (int), position, archived_at

**tasks (SD)**
| column | type |
|---|---|
| space_id | FK |
| project_id | FK null |
| parent_id | FK tasks null |
| number | int null (per project) |
| title | string |
| description | jsonb null |
| description_md | text null |
| description_text | text null |
| status_id | FK statuses |
| priority | enum null |
| start_date | date null |
| due_date | date null |
| started_at | datetime null (first in_progress) |
| done_at | datetime null |
| estimate_minutes | int null |
| next_action | string null |
| waiting_on | string null |
| recurrence_rule | string null |
| recurrence_parent_id | FK tasks null |
| position | double |
| version | int default 1 |
| archived_at | datetime null |

Indexes: (space_id, status_id), (project_id, number) unique, (due_date), (done_at), full-text on (title, description_text).

**task_type_task** — task_id, task_type_id (pivot, allows Bug + Refactor like in Notion)

**module_task** — task_id, module_id

**taggables** — tag_id, taggable_id, taggable_type (polymorphic: tasks, notes)

**task_dependencies** — task_id, depends_on_task_id

**task_focus** — task_id, date (unique pair)

**daily_reports** — user_id, date (unique per user), title (generated), content (jsonb), content_md, content_text, summary (string null), energy (tinyint null), blockers_md (text null), plan_md (text null), wrapped_up_at (datetime null), version

**report_task** — daily_report_id, task_id, reasons (jsonb array), note (text null) — unique (daily_report_id, task_id)

**notes (SD)** — user_id, space_id null, project_id null, task_id null, parent_id null, type (page, meeting, template), title, icon, cover, content (jsonb), content_md, content_text, meeting_at (null), attendees (jsonb null), is_pinned, position, version

**note_links** — source_note_id, target_type, target_id (backlinks from mentions)

**boards (SD)** — user_id, space_id null, project_id null, task_id null, title, scene (jsonb), thumbnail_path, version

**time_entries** — user_id, task_id null, project_id null, space_id, description, started_at, ended_at null, duration_seconds (int null), is_billable, hourly_rate_snapshot (decimal null), invoice_id null, source (timer/manual/import)

Constraint: partial unique index `(user_id) WHERE ended_at IS NULL` → one running timer.

**invoices (SD)** — user_id, client_id, number (unique), status, issue_date, due_date, currency, subtotal, tax_rate, tax_amount, discount, total, notes, payment_terms, sent_at, paid_at, pdf_path

**invoice_lines** — invoice_id, project_id null, task_id null, description, quantity (decimal hours/units), unit_price, amount, position

**deployments** — user_id, project_id, version, environment, status, deployed_at, notes (jsonb), notes_md, commit_ref, commit_url

**deployment_task** — deployment_id, task_id

**saved_views** — user_id, scope_type (global/space/project), scope_id null, name, icon, type (table/board/calendar/timeline/list), config (jsonb: filters, sorts, group_by, sub_group_by, columns, widths), position, is_default

**dashboards** — user_id, space_id null, name, layout (jsonb), widgets (jsonb), is_default

**daily_snapshots** — user_id, space_id, date, counts (jsonb by status category)

**attachments** — attachable_type, attachable_id, disk, path, original_name, mime, size

**notifications** — Laravel default table

**activity_log** — spatie/laravel-activitylog

**weekly_reviews** — user_id, week_start (date), content (jsonb), content_md, stats (jsonb), generated_at

### 10.2 Relationships (ERD)

```mermaid
erDiagram
  USERS ||--o{ SPACES : owns
  SPACES ||--o{ PROJECTS : contains
  SPACES ||--o{ STATUSES : defines
  SPACES ||--o{ TASK_TYPES : defines
  SPACES ||--o{ MODULES : defines
  CLIENTS ||--o{ PROJECTS : orders
  PROJECTS ||--o{ TASKS : has
  TASKS ||--o{ TASKS : subtasks
  TASKS }o--o{ TASK_TYPES : typed
  TASKS }o--o{ MODULES : grouped
  TASKS }o--o{ DAILY_REPORTS : "worked on (report_task)"
  TASKS ||--o{ TIME_ENTRIES : tracked
  PROJECTS ||--o{ TIME_ENTRIES : tracked
  TIME_ENTRIES }o--o| INVOICES : billed
  CLIENTS ||--o{ INVOICES : billed
  INVOICES ||--o{ INVOICE_LINES : lines
  PROJECTS ||--o{ DEPLOYMENTS : released
  DEPLOYMENTS }o--o{ TASKS : ships
  PROJECTS ||--o{ NOTES : docs
  NOTES ||--o{ NOTES : children
  PROJECTS ||--o{ BOARDS : boards
  USERS ||--o{ SAVED_VIEWS : saves
  USERS ||--o{ DASHBOARDS : builds
```

### 10.3 Seed data (first run)

- Spaces: **ANEF** (green, non-billable, 40 h/week), **Freelance** (orange, billable), **Learning** (blue).
- ANEF modules: PV, TAJ, Valorisation, Délimitation, Repression dashboard, Performance dashboard, Zones/Forêts, Contrats, Reporting.
- Default statuses & types per space.
- Built-in saved views (§6.7).
- Default home dashboard.
- Report template.

---

## 11. Routes and API

### 11.1 Web (Inertia pages)

| Method | URI | Page |
|---|---|---|
| GET | `/` | redirect → `/today` |
| GET | `/today` | Today |
| GET | `/dashboard` | Home dashboard (`?space=`) |
| GET | `/inbox` | Inbox |
| GET | `/reports` | Reports list + heatmap |
| GET | `/reports/{date}` | Daily report (`2026-11-11`) |
| GET | `/reviews/{week}` | Weekly review (`2026-W46`) |
| GET | `/s/{space}` | Space home |
| GET | `/p/{project:key}` | Project overview |
| GET | `/p/{project:key}/tasks` | Project tasks (`?view=`) |
| GET | `/t/{KEY-number}` | Task full page (`REP-42`) |
| GET | `/notes/{note}` | Note |
| GET | `/boards/{board}` | Whiteboard |
| GET | `/time` | Time entries / timesheet |
| GET | `/clients`, `/clients/{client}` | Clients |
| GET | `/invoices`, `/invoices/{invoice}` | Invoices |
| GET | `/settings/*` | Settings |
| GET | `/import/notion` | Import wizard |

### 11.2 JSON endpoints (web session; also Sanctum token for Flutter later)

| Method | URI | Purpose |
|---|---|---|
| POST | `/api/tasks` | Create (supports smart text) |
| PATCH | `/api/tasks/{task}` | Update properties |
| PATCH | `/api/tasks/{task}/content` | Autosave description |
| POST | `/api/tasks/{task}/complete` | Done |
| POST | `/api/tasks/{task}/focus` | Toggle focus (date) |
| POST | `/api/tasks/reorder` | Positions (board/list) |
| GET | `/api/views/{view}/tasks` | Query a saved view |
| PATCH | `/api/reports/{date}/content` | Autosave report |
| POST | `/api/reports/{date}/wrap-up` | Wrap-up flow |
| PATCH | `/api/notes/{note}/content` | Autosave note |
| PATCH | `/api/boards/{board}/scene` | Autosave board |
| POST | `/api/timer/start` | `{task_id | project_id}` |
| POST | `/api/timer/stop` | |
| GET | `/api/timer` | Running timer |
| POST | `/api/time-entries` | Manual entry |
| GET | `/api/search?q=` | Global search |
| GET | `/api/widgets/{widget}` | Dashboard widget data (`?range=&space=`) |
| POST | `/api/deployments` | Log deployment (also webhook with token) |
| POST | `/api/invoices/generate` | From time entries |
| GET | `/api/invoices/{invoice}/pdf` | PDF |
| POST | `/api/import/notion` | Upload ZIP → job |
| GET | `/api/export` | Full export ZIP (job + download link) |

---

## 12. Security, backups, performance

**Security**
- Laravel auth (starter kit) + **2FA** (TOTP) because it holds client & invoice data.
- Policies on every model (`user_id` ownership) even though single user.
- Rate limiting on auth + API.
- Validate/whitelist filter JSON; never raw SQL from client.
- Sanitize HTML on export; BlockNote JSON never rendered as raw HTML server-side without sanitization.
- File uploads: mime whitelist, size limits, stored outside public root, served via signed URLs.
- HTTPS only; secure cookies; CSRF (Inertia handles).
- Deployment webhook: per-user secret token, HMAC signature.

**Backups**
- `spatie/laravel-backup`: daily DB + storage → second disk (another server, S3-compatible, or Google Drive). Keep 7 daily, 4 weekly, 6 monthly.
- Weekly **Markdown export** of all notes/reports to a separate folder (human-readable even if the app dies).
- Monthly restore test (calendar reminder).

**Performance targets**
- Today page TTI < 1 s on local network.
- Command palette results < 100 ms (local index of recent items + server search).
- Table view 1,000 tasks smooth (virtualized rows with TanStack Virtual).
- Eager loading everywhere; indexes per §10; dashboard metrics cached 60 s (bust on writes).

---

## 13. Testing strategy

| Level | Tool | What |
|---|---|---|
| Unit | Pest | DurationParser, smart task parser, RRULE next date, filter JSON → query, rate resolution |
| Feature | Pest | Auto-link rules (§7.1), status side effects, one running timer, invoice generation locks entries, report auto-creation, Notion import (fixture ZIP) |
| Frontend unit | Vitest + Testing Library | Filter builder, duration input, hotkeys |
| E2E | Playwright | Morning flow (open → focus → timer → done → wrap-up); create invoice from time; command palette flows |
| Static | Larastan (level 6+), TypeScript strict, ESLint | |

CI: GitHub Actions — Pint check, Larastan, Pest, `tsc --noEmit`, Vitest, build. Playwright nightly.

---

## 14. Deployment

**Development:** Ubuntu laptop · Laravel Sail (Docker) or local PHP + Postgres · `composer run dev` (server, queue, Vite, logs).

**Production options (pick one):**

| Option | Notes |
|---|---|
| **A. Small VPS + Docker** (FrankenPHP or Nginx/PHP-FPM, Postgres, Meilisearch, queue worker, scheduler) | Cleanest; ~5 €/month; HTTPS via Caddy/FrankenPHP automatic |
| **B. Home server / existing Windows server** | Possible, but prefer Docker or WSL2; make sure it's backed up and reachable only via VPN/Tailscale if private |
| **C. Laravel Cloud / managed** | Easiest ops, costs more |

**Must-have in prod:** queue worker (supervisor/systemd), `schedule:run` every minute, daily backups, HTTPS, `APP_DEBUG=false`, log rotation, uptime ping.

**Access:** private app → put behind **Tailscale** or Cloudflare Access in addition to login (defense in depth).

**PWA:** manifest + service worker → "Install app" on desktop/phone; offline read-only cache of Today & latest report [LATER].

---

## 15. Roadmap

Estimates assume evenings/weekends (~8–10 h/week). Each phase ends with **"I use it daily for one week"** before moving on.

### Phase 0 — Setup (week 1)
- [ ] New Laravel project with React starter kit (Inertia + TS + shadcn)
- [ ] Postgres, Pint, Larastan, Pest, ESLint, Prettier, GitHub repo + CI
- [ ] App shell: sidebar, top bar, dark theme, side peek component, hotkeys hook
- [ ] laravel-data + TS transformer + Ziggy wired

### Phase 1 — MVP "Replace Notion for the day job" (weeks 2–5) → **v0.1**
- [ ] Spaces, statuses, types, modules (seeded)
- [ ] Projects (CRUD, key, colors)
- [ ] Tasks: CRUD, table view, board view (dnd), side peek, property pills, inline editing
- [ ] BlockNote editor with autosave (task description)
- [ ] Daily reports: auto-create, auto sections, editor body, `[` `]` navigation
- [ ] Auto-link rules (§7.1) + status side effects (§7.2)
- [ ] Focus today + Today page
- [ ] Timer (start/stop, top bar) + manual entry
- [ ] Wrap-up flow
- [ ] Command palette (navigation + core commands) + quick capture + Inbox
- [ ] Home dashboard v1: KPI cards + 2 charts (done per day, hours per project)
- [ ] Notion CSV/Markdown import (my real data)

**Definition of done v0.1:** I stop using Notion for daily reports and tasks.

### Phase 2 — Notes & views (weeks 6–8) → **v0.2**
- [ ] Notes with nested tree, mentions, backlinks, templates
- [ ] Meeting notes with action items → tasks
- [ ] Calendar view, list view, saved views with filter builder
- [ ] Custom editor blocks: callout, task embed, task query
- [ ] Global search (DB full-text)
- [ ] Export note/report → Markdown/PDF

### Phase 3 — Freelance (weeks 9–11) → **v0.3**
- [ ] Clients, rates resolution, billable defaults
- [ ] Timesheet week view
- [ ] Invoices: generate from time, manual lines, PDF, statuses, overdue job
- [ ] Freelance dashboard widgets (unbilled, outstanding, revenue)
- [ ] Project budget alerts

### Phase 4 — Insights (weeks 12–13) → **v0.4**
- [ ] Weekly review auto-generation + export
- [ ] Period report generator (FR/EN)
- [ ] Charts catalog (throughput, created vs done, cycle time, CFD with daily snapshots, heatmap)
- [ ] Custom dashboards (grid + widgets)
- [ ] Deployments log + links to tasks

### Phase 5 — Boards & polish (weeks 14–16) → **v1.0**
- [ ] Excalidraw whiteboards + embed block + thumbnails
- [ ] Timeline view
- [ ] Recurring tasks, dependencies, stale nudges, notifications center
- [ ] Smart task parsing in palette
- [ ] Meilisearch, 2FA, backups configured, PWA install
- [ ] Full export ZIP

### Later / ideas backlog
- [ ] Flutter mobile app (quick capture, timer, today, report writing) using Sanctum API
- [ ] AI summaries (Claude API) for weekly/period reports, "what did I do on module X?"
- [ ] Deployment webhook from GitHub Actions / deploy scripts
- [ ] Git integration: link commits/PRs to tasks via `REP-42` in commit messages
- [ ] Idle detection & Pomodoro
- [ ] Quotes & expenses (profit per client)
- [ ] Telegram bot for quick capture
- [ ] Calendar sync (Google/Outlook ICS) for meetings
- [ ] Offline mode (PWA cache + queue)
- [ ] Share a read-only report link with manager/client (signed URL)
- [ ] Client portal (client sees project progress + invoices)

---

## 16. Success metrics

| Metric | Target after 1 month of use |
|---|---|
| Days with a report that has ≥ 1 linked task | ≥ 90% of working days |
| Tasks still on "To do" but overdue | < 5 at any time |
| Wrap-up time | < 3 minutes |
| Time to capture a task | < 5 seconds |
| Weekly review generated & sent | every week |
| Freelance billable hours invoiced | 100% (no forgotten hours) |
| Notion still used for work tracking | No |

---

## 17. Risks and mitigations

| Risk | Impact | Mitigation |
|---|---|---|
| Scope creep (building a full Notion) | Never finish | Strict phases; MVP DoD; ideas go to backlog |
| Editor complexity (custom blocks, autosave conflicts) | Data loss, bugs | Start with stock BlockNote; versioned saves; daily backups; Markdown mirror |
| Losing data | Very high | Backups + weekly Markdown export + restore test |
| Building instead of working | Productivity drop | Keep Notion working until v0.1 DoD; timebox dev |
| Library changes (BlockNote/Excalidraw majors) | Rework | Pin versions; wrap libs in own components (`components/editor/Editor.tsx`) |
| Over-automation creates noise (too many auto-links) | Reports cluttered | Reasons stored; report sections filter by reason; settings to disable some triggers |
| Hosting/security of client data | Breach | 2FA, private network access, HTTPS, updates |

---

## 18. Open questions

1. One daily report **global** (current choice) vs one per space? → Global with space tabs; revisit after 2 weeks of use.
2. Should weekends create reports automatically? (default: no, created on demand)
3. Invoice language/legal mentions for Morocco (ICE, IF, RC, TVA mentions) — confirm requirements for freelance status (auto-entrepreneur?).
4. Currency: MAD default + EUR for foreign clients? Multi-currency totals on dashboard → convert or show separately (default: separately).
5. ULIDs vs bigint IDs (ULIDs nicer for future sync/mobile offline).
6. Self-host Meilisearch from day one or wait? (wait — DB full-text first)
7. PDF engine: Browsershot (needs Chrome on server) vs DomPDF (simpler)?

---

## 19. Appendices

### Appendix A — Notion import mapping

**Master Tasks.csv → tasks**

| Notion column | Orbit field | Rule |
|---|---|---|
| Name | title | trim; if > 120 chars → title = first sentence, rest → description |
| Status | status_id | *Not started → To do*, *In progress → In progress*, *Done → Done* (editable in wizard) |
| Priority | priority | *Low/Medium/High* → `low/medium/high`; if all rows are Low (template default) → option "import as empty" |
| Start Date | start_date | parse "July 20, 2026" |
| Due Date | due_date | parse |
| Daily Report | report_task | each "Report @July 20, 2026" → date → link to that report (create report if missing) |
| Type | task_type_task | split by comma → Bug / Feature / Refactor |
| page .md body | description | Markdown → BlockNote JSON |

**Daily Reports.csv → daily_reports**

| Notion column | Orbit field | Rule |
|---|---|---|
| Name | — | ignored (title regenerated) |
| Date | date | parse; duplicates merged |
| Status / Progress | — | ignored (computed in Orbit) |
| App Deployements | deployments | "Deployed" → create deployment (project chosen in wizard, version "imported") |
| Tasks | report_task | matched by task title |
| page .md body | content | sections "Key Focus for Today", "Work Log & Notes", "Blockers / Issues" mapped to report sections |

### Appendix B — Default daily report template

```markdown
## 🎯 Key focus
<!-- auto: focus tasks -->

## 📝 Work log & notes
-

## ⛔ Blockers / issues
-

## 🔜 Plan for tomorrow
- [ ]
```

### Appendix C — Weekly review template

```markdown
# Week {{week}} — {{start}} → {{end}}

## 📊 Numbers
- Tasks done: {{done_count}} · Hours: {{hours}} · Deployments: {{deploy_count}} · Avg energy: {{energy}}

## ✅ Done (by project → module)
{{done_grouped}}

## 🔄 Still in progress
{{in_progress}}

## ⛔ Blockers
{{blockers}}

## 🗣️ Decisions
{{decisions}}

## 🎯 Next week focus
- [ ]

## 💭 Reflection
- Went well:
- To improve:
```

### Appendix D — Duration input grammar

| Input | Minutes |
|---|---|
| `90` / `90m` | 90 |
| `1h` | 60 |
| `1h30` / `1h 30m` / `1:30` | 90 |
| `1.5` / `1.5h` | 90 |
| `2d` | 2 × 8 h = 960 (workday length from settings) |

### Appendix E — Day status formula (server)

```php
$total = $report->tasks()->count();
$focus = $report->focusTasks();            // task_focus for report date
$focusDone = $focus->whereNotNull('done_at')->count();
$done = $report->tasks()->whereDate('done_at', $report->date)->count();

return match (true) {
    $total === 0                                  => DayStatus::Empty,       // ⚪
    $focus->count() > 0 && $focusDone === $focus->count() => DayStatus::AllFocusDone, // 🟢
    $done > 0                                     => DayStatus::InProgress,  // 🔵
    default                                       => DayStatus::NothingClosed, // 🟠
};
```

### Appendix F — First commands to start

```bash
laravel new orbit            # choose React starter kit, Pest, PostgreSQL
cd orbit
composer require spatie/laravel-data spatie/laravel-typescript-transformer \
  spatie/laravel-activitylog spatie/laravel-backup league/commonmark
npm i @blocknote/core @blocknote/react @blocknote/shadcn \
  @excalidraw/excalidraw @tanstack/react-table @tanstack/react-query \
  @tanstack/react-virtual @dnd-kit/core @dnd-kit/sortable recharts cmdk \
  zustand date-fns date-fns-tz react-grid-layout zod
composer run dev
```

*(Check each package's docs for the current install command and React version compatibility before installing.)*

---

*End of PROJECT.md — update this file whenever a decision changes. Decisions log lives in `docs/decisions/` (one short ADR per decision).*
