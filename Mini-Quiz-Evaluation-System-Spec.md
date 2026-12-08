<div align="center">

# Mini Quiz & Evaluation System

### Final Product Requirements & Technical Specification

**نظام التقييم والاختبارات المصغرة**

| | |
|---|---|
| **Document type** | Implementation specification for Codex (VS Code) |
| **Version** | v2 — Final, approved for execution |
| **Date** | 7 December 2026 |
| **Project status** | New build from scratch |
| **Interface language** | Arabic (RTL), fully localized |
| **Delivery window** | 12 working days |

</div>

---

## Contents

1. [Authority and Non-Negotiables](#1-authority-and-non-negotiables)
2. [Project Overview](#2-project-overview)
3. [Approved Decisions](#3-approved-decisions)
4. [Technology and Architecture](#4-technology-and-architecture)
5. [Roles and Permissions](#5-roles-and-permissions)
6. [Questions, Media, and Snapshots](#6-questions-media-and-snapshots)
7. [Student Experience](#7-student-experience)
8. [Global Timer, Extensions, and Recovery](#8-global-timer-extensions-and-recovery)
9. [Identity, Resume, and Reset](#9-identity-resume-and-reset)
10. [Evaluation Rules](#10-evaluation-rules)
11. [Admin Dashboard](#11-admin-dashboard)
12. [Teacher Dashboard](#12-teacher-dashboard)
13. [Data Model](#13-data-model)
14. [Routes and Responsibilities](#14-routes-and-responsibilities)
15. [Visual Design System](#15-visual-design-system)
16. [Security and Reliability](#16-security-and-reliability)
17. [Testing Requirements](#17-testing-requirements)
18. [Delivery Plan](#18-delivery-plan)
19. [Codex Working Rules](#19-codex-working-rules)
20. [Open Item](#20-open-item)
21. [Definition of Done](#21-definition-of-done)

---

## 1. Authority and Non-Negotiables

This document is the single source of truth. Every rule marked **Approved** is a product rule, not a suggestion.

> **Never violate the following:**
>
> 1. One examination only. Every question has exactly two answers: `نعم` / `لا`.
> 2. No scores, percentages, grades, or pass marks.
> 3. One global timer. No per-question timers.
> 4. At most **two** automatic extensions of **2 minutes** each (4 minutes total).
> 5. After extension two, never reopen the whole exam. A teacher may reopen **only selected unanswered questions**.
> 6. The student never sees the final result (`مستوفي` / `غير مستوفي`). Only a submission-received confirmation.
> 7. Attempt snapshots are immutable. Later question edits never alter past attempts.
> 8. The server is the source of truth for time, state, answers, and permissions. JavaScript is display only.
> 9. Frontend stack is Blade + Vanilla JS + Tailwind CSS. **No React, Vue, or Inertia.**

---

## 2. Project Overview

An Arabic-first, responsive web platform that runs a **checklist-style evaluation**, not a traditional scored quiz. It has three interfaces:

| Interface | Purpose |
|---|---|
| **Admin Dashboard** | Manage the question bank, media, exam settings, teacher accounts, activity logs, and SQL export. |
| **Student Examination** | Name-only entry. Start or resume an attempt without any account or password. |
| **Teacher Dashboard** | View statistics and results, review attempt details, reset attempts, and reopen unanswered questions after both extensions are exhausted. |

**Single-examination scope.** All students take the same exam: the same active questions, in the exact order set by the Admin, with no randomization.

**Beneficiaries:** system administrators, teachers, and students or assessed participants.

---

## 3. Approved Decisions

| # | Topic | Approved decision |
|---|---|---|
| 1 | Teacher date filter | Filter attempts by **submission date**. |
| 2 | Reopened question lifetime | Stays open until the teacher **manually closes** the recovery opportunity. No automatic timer. |
| 3 | Result visibility to student | Student sees a **receipt-confirmation message only**. The result is stored and shown in Admin and Teacher dashboards. |
| 4 | Arabic letter normalization | Apply **أ/إ/آ → ا** and **ى → ي**, plus trimming and collapsing extra spaces, when matching names. |
| 5 | Media size limits | Images **5 MB**, audio **15 MB**, video **500 MB**. |
| 6 | Example original duration | Configured by Admin. The approved example is **5 minutes**. |
| 7 | Reopen authority | Reopening and closing recovery is a **Teacher** action, from the attempt detail modal. |
| 8 | Export scope | SQL export filtered by **attempt submission date**. Users and passwords are excluded. |
| 9 | Availability | Exam is always available by default. No scheduled open/close dates. Admin may disable it globally. |

---

## 4. Technology and Architecture

### 4.1 Stack

| Layer | Technology |
|---|---|
| Backend | Laravel (latest version supported by the installed PHP) |
| Server-rendered UI | Blade |
| Interactivity | Vanilla JavaScript + Fetch API |
| Styling | Tailwind CSS |
| Database | MySQL |
| Charts | Chart.js |
| Media playback | Native HTML5 `<audio>` / `<video>` |
| Media storage | Laravel local filesystem (Storage) |
| Authentication | Laravel authentication with role-based authorization |
| Layout | Arabic, RTL |

### 4.2 Starting point

New project. Inspect the workspace first. If empty, scaffold a fresh Laravel app. Never overwrite unrelated files without checking.

### 4.3 Code organization

```
app/
  Models/
  Enums/                    # AttemptStatus, OverallResult, AnswerValue, MediaType, UserRole
  Http/
    Controllers/{Admin,Teacher,Student}/
    Requests/
    Middleware/
  Policies/
  Services/                 # AttemptLifecycle, TimerExpiry, Evaluation,
                            # Media, AuditLog, SqlExport, NameNormalizer
resources/
  views/{layouts,admin,teacher,student,components}/
  js/                       # student-exam.js, teacher-modal.js, charts.js
  css/
database/{migrations,seeders}/
tests/{Feature,Unit}/
```

Keep business logic out of Blade and controllers. Use Form Requests, policies or middleware, and dedicated services.

---

## 5. Roles and Permissions

| Capability | Admin | Teacher | Student |
|---|:---:|:---:|:---:|
| Authenticate (login) | ✔ | ✔ | — |
| Manage questions (create, edit, delete, reorder, activate) | ✔ | ✘ | ✘ |
| Upload and manage media | ✔ | ✘ | ✘ |
| Configure duration and enable/disable the exam | ✔ | ✘ | ✘ |
| Manage Teacher accounts | ✔ | ✘ | ✘ |
| View all attempts and results | ✔ | ✔ | Own attempt only |
| Reset a student attempt | ✔ | ✔ | ✘ |
| Reopen unanswered questions / close recovery | ✘ | ✔ | ✘ |
| Export SQL | ✔ | ✘ | ✘ |
| View activity logs | ✔ | Relevant history only | ✘ |
| Answer questions | ✘ | ✘ | ✔ |

**Enforcement.** Use middleware, policies, or gates on every route, including Fetch/AJAX endpoints. Hiding a button is not authorization. Deactivated teachers cannot log in or act.

**Students** have no account. They enter a name, answer `نعم` / `لا`, navigate under the mandatory-answer rules, and may resume an unfinished attempt. They can never reach dashboards or other students' data.

---

## 6. Questions, Media, and Snapshots

### 6.1 Question model

- Text or instructions (optional when media carries the prompt).
- Active/inactive flag, sort order, timestamps, optional internal admin notes (never shown to students).
- Formats: text, image, audio, video, and any combination, with **multiple attachments per question**.

### 6.2 Ordering

Questions appear in the exact Admin-defined order. Numbering follows that order. No randomization.

### 6.3 Media rules

| Rule | Requirement |
|---|---|
| Storage | Local, via Laravel Storage. No third-party cloud. |
| Table | Separate `question_media` table. Never store a path list in a question column. |
| Filenames | Generated unique, encrypted-style names. Never trust user-supplied names as paths. |
| Validation | Server-side check of extension, MIME type, and size. |
| Limits | **Image ≤ 5 MB · Audio ≤ 15 MB · Video ≤ 500 MB.** Define in configuration. |
| Access | Protected delivery. No guessable URLs. Prevent path traversal. |
| Playback | Responsive native HTML5 players. **No autoplay with sound.** |
| Layout | Media stays inside the question container and preserves aspect ratio. |
| Accessibility | Accessible labels and fallback text where practical. |

Admin media experience: multi-file upload, preview before save, type and filename shown per attachment, remove and replace. Deleting a file must never break a historical snapshot, and media referenced by historical attempts must not be physically deleted.

### 6.4 Attempt snapshot (historical integrity)

When a student starts an attempt, the system immediately takes a **frozen snapshot** of the active questions:

- Source question reference (nullable if later deleted).
- Question text at attempt start.
- Display order.
- Media references and the metadata needed to render them historically.

Any later edit, delete, deactivation, or reorder by Admin applies to **future attempts only**. Existing and running attempts are never affected. Use soft deletes or an equivalent safe strategy.

---

## 7. Student Experience

### 7.1 Entry screen

Arabic title and instructions, a name input, a Start/Continue button, and clear validation messages. On submit:

1. Normalize the name (see [Section 9](#9-identity-resume-and-reset)).
2. If an unfinished attempt exists, resume it.
3. If a completed, non-reset attempt exists, block a new one.
4. Otherwise create a new attempt and snapshot the active questions.

Document the limitation that name-only identity cannot distinguish two different people with the same name.

### 7.2 Examination screen

One question per screen, with no full page reload. Include:

- Minimal identity indicator and a prominent global countdown.
- Current number and total count (e.g. 3 / 12).
- Question text and all media.
- Two answer controls: `نعم` and `لا`.
- Previous / Next controls and a numbered navigation bar.
- A **green check** on every answered question number; unanswered numbers are visibly distinct.
- A visible save state: saving, saved, or error.
- The **Final Submit** button, shown only when all questions are answered.

### 7.3 Answer saving

- Selecting an answer saves automatically through Fetch. The page is never reloaded.
- A student may change a previous answer while that question is still editable.
- The server is the source of truth. A failed save is **not** treated as an answer: keep the student on the question and show a retry message.

### 7.4 Mandatory navigation

- Next and forward numbered navigation are blocked until the current question has a saved answer.
- Previous navigation always remains available.
- Blocked attempt message: `يرجى الإجابة عن السؤال أولاً للمتابعة.`
- The **same rule is enforced on the backend**, so manual endpoint calls cannot bypass it.

### 7.5 Final submission and post-submission

- The Submit button appears only when all required questions are answered.
- A confirmation dialog precedes submission.
- On success: lock all answers, set `submitted_at`, compute the overall result, and prevent further edits (except through an authorized reset or recovery flow).
- The student sees a **receipt-confirmation message only**, never `مستوفي` / `غير مستوفي`.

---

## 8. Global Timer, Extensions, and Recovery

> **Critical business rule.** Implement with transactions, locking, and idempotency.

### 8.1 One authoritative timer

- One timer for the whole exam. The Admin sets the original duration (approved example: 5 minutes).
- Starts when the student starts. Survives refresh, browser close, and resume.
- Laravel stores authoritative timestamps. The browser countdown is display only. The server validates every operation against official timestamps.

### 8.2 Two automatic extensions

When the original time expires and unanswered questions remain:

| Step | Action | `extension_count` |
|---|---|:---:|
| Original time ends | Server grants **extension 1** (+2 min). Message: `تم تمديد وقت الاختبار لمدة دقيقتين إضافيتين.` | 0 → 1 |
| Extension 1 ends | Server grants **extension 2** (+2 min). Same message. | 1 → 2 |
| Extension 2 ends | **No third extension.** Move to recovery state (8.3) if questions remain. | 2 |

Maximum total extension: **4 minutes**. Extensions are applied by the server only. Refreshes, duplicate requests, background jobs, and race conditions must never grant more than two.

### 8.3 After the second extension

If unanswered questions remain:

- Do **not** grant another extension and do **not** close the attempt as completed.
- Set status `awaiting_teacher` (display: `بانتظار تدخل المعلم`).
- **Lock all answered questions.**
- Show the student: `انتهى الوقت المسموح. يرجى التواصل مع المعلم لاستكمال الأسئلة غير المجابة.`
- Flag unanswered questions clearly in the Teacher Dashboard.

If all questions are answered by then, finalize normally and compute the result.

### 8.4 Teacher reopening (narrow recovery)

Reopening is a scoped recovery action, **not** a new attempt and **not** a timer reset.

1. Teacher opens the attempt detail modal and reviews unanswered questions.
2. Teacher selects **only unanswered** questions and confirms.
3. Only those questions become editable. Answered questions stay locked.
4. The student can answer **only** the reopened questions and cannot navigate to or edit any other.
5. Each reopened question stays open **until the teacher manually closes** the opportunity. No automatic timer is invented.
6. Once all required questions are answered and recovery is closed, the system finalizes the result.

Backend must validate: caller role, that both extensions are exhausted, that selected questions are unanswered, and that every submitted answer targets a currently reopened question of that exact attempt. A student must never be able to trigger this. Audit who reopened, which question IDs, when opened, and when closed.

### 8.5 Attempt state machine

```mermaid
stateDiagram-v2
    [*] --> in_progress: Student starts
    in_progress --> in_progress: Extension 1 / 2 granted by server
    in_progress --> completed: All answered and submitted
    in_progress --> awaiting_teacher: Extension 2 expired, questions unanswered
    awaiting_teacher --> teacher_reopened: Teacher reopens selected questions
    teacher_reopened --> completed: All answered and teacher closes recovery
    completed --> [*]
    in_progress --> reset: Admin or Teacher reset
    awaiting_teacher --> reset: Admin or Teacher reset
    teacher_reopened --> reset: Admin or Teacher reset
    completed --> reset: Admin or Teacher reset
```

User-facing label for every unfinished state remains `قيد الاختبار` (yellow). Dashboards may add a secondary badge `يتطلب تدخل المعلم`.

### 8.6 Reliability

- Use DB transactions and row-level locking when processing expiry and extensions.
- Make extension processing **idempotent**.
- A scheduler or job may process expired attempts, but endpoints must also detect and process expiry safely. Correctness must not depend on the browser staying open.
- Every answer-save endpoint checks the attempt's current state and allowed question IDs.

---

## 9. Identity, Resume, and Reset

### 9.1 Name normalization (Approved)

Apply consistently and document the policy:

1. Trim leading/trailing whitespace.
2. Collapse repeated internal spaces to one.
3. Unify hamza forms: `أ` `إ` `آ` → `ا`.
4. Unify `ى` → `ي`.
5. Store both the display name and `normalized_student_name`.

### 9.2 One-attempt rule

- One normal attempt per normalized name.
- A completed attempt blocks a new one unless an authorized reset occurs.
- Browser local storage is never the authoritative identity or attempt record.
- Bind each attempt to a secure session or token in addition to name lookup. Never trust a student-supplied attempt ID alone.

### 9.3 Resume

Entering the same normalized name restores saved answers, the exact snapshot and order, and the timer and extension count from server timestamps. If the attempt is `awaiting_teacher`, show the Arabic notice and block unrestricted navigation.

### 9.4 Reset

Admin and Teacher may reset an attempt. A reset must:

- Require explicit confirmation and a reason where practical.
- Be authorized on the backend.
- Be recorded in the audit log: actor, role, target student and attempt, timestamp, reason.
- **Preserve** the previous attempt as history, then allow a new attempt on the next start.

---

## 10. Evaluation Rules

The system is a checklist. Never compute a percentage, score, grade, or pass mark.

### 10.1 Per-question status

| Answer | Status | Colour |
|---|---|---|
| `نعم` | Compliant | Green |
| `لا` | Non-compliant | Red |
| None saved | `غير مجاب` | Neutral / warning |

### 10.2 Overall attempt status

| Condition | Label | Colour |
|---|---|---|
| All required questions answered `نعم` | `مستوفي` | Green |
| All answered, at least one `لا` | `غير مستوفي` | Red |
| Any question unanswered (incomplete attempt) | `قيد الاختبار` | Yellow |

Never finalize a partially answered attempt as `مستوفي` or `غير مستوفي`. The result is computed only after every required question has an answer.

---

## 11. Admin Dashboard

### 11.1 Overview cards

Total attempts · Completed · In progress · Awaiting teacher · `مستوفي` count · `غير مستوفي` count. Charts (Chart.js) only where they add real insight.

### 11.2 Question management

List with order and active state; create, edit, multi-media upload with preview, reorder, activate/deactivate, safe delete, clear validation errors. Changes affect future attempts only.

### 11.3 Examination settings

Original duration and global enable/disable. The extension policy is fixed (2 × 2 minutes) and must not be configurable.

### 11.4 Teacher accounts

Create, edit, deactivate/reactivate, reset password, view status. Secure password hashing. Account status enforced at login and authorization.

### 11.5 SQL export

Export **examination data only** as a downloadable `.sql` file.

- Inputs: start date and end date, filtered by **attempt submission date**.
- Exports completed attempts in range: student names, attempts, answers, question snapshots and media metadata, and overall results.
- Preserve primary keys, foreign keys, and relationships. Order statements to satisfy foreign keys. Wrap in a transaction or use import-safe statements.
- **Exclude** admin and teacher accounts, passwords, authentication data, and unrelated settings.
- Valid, properly escaped SQL. Never concatenate untrusted input. Stream large exports. Show the selected range in the UI and in export metadata. Reject invalid ranges.

### 11.6 Activity log

Listing of audited events (see [Section 13.9](#139-activity_logs)).

---

## 12. Teacher Dashboard

### 12.1 Insights

Total attempts, completed, in progress, awaiting teacher, `مستوفي`, `غير مستوفي`, and Chart.js charts for date-based statistics.

### 12.2 Student list

Student name and status with the approved colours, search, and filters including a **submission-date range** (Approved).

### 12.3 Attempt detail modal

Opens without a full page reload and shows:

- Student name, attempt reference, overall status.
- Start time, original expiry, current expiry, extension count, submission time, elapsed duration.
- Every question in original order, with text and historical media.
- The student's answer or `غير مجاب`, with per-question status and colour.
- Progress: total, answered, unanswered. Unanswered questions are made obvious.
- Recovery state and history.
- Actions: reset attempt, reopen selected unanswered questions, close recovery.

The reopen action appears only when both extensions are exhausted and unanswered questions remain. **Visibility is never authorization.** The backend validates everything.

---

## 13. Data Model

Suggested normalized schema. Adjust names to Laravel conventions but preserve the rules and relationships.

### 13.1 `users`
`id`, `name`, `username` (unique), `password` (hashed), `role` (`admin` | `teacher`), `is_active`, timestamps.

### 13.2 `questions`
`id`, `content`, `is_active`, `sort_order`, `admin_notes` (nullable), timestamps, `deleted_at` (soft delete).

### 13.3 `question_media`
`id`, `question_id` (FK), `media_type` (`image` | `audio` | `video`), `disk`, `file_path`, `original_name`, `mime_type`, `file_size`, `sort_order`, timestamps.

### 13.4 `exam_settings`
Single row or controlled key/value: `duration_minutes`, `is_enabled`, timestamps. Extension count and length are fixed business rules, not settings.

### 13.5 `exam_attempts`
`id`, `student_name`, `normalized_student_name`, `status` (`in_progress` | `awaiting_teacher` | `teacher_reopened` | `completed`), `started_at`, `original_expires_at`, `current_expires_at`, `extension_count` (0–2), `final_expired_at` (nullable), `submitted_at` (nullable), `overall_result` (nullable: `compliant` | `non_compliant`), timestamps.

Index normalized name and active-attempt lookup. The uniqueness strategy must allow historical attempts to remain after resets, while preventing duplicate active attempts under concurrent starts.

### 13.6 `attempt_questions` (snapshot)
`id`, `attempt_id`, `source_question_id` (nullable), `question_text_snapshot`, `sort_order`, `media_snapshot` (JSON or normalized table), timestamps.

### 13.7 `attempt_answers`
`id`, `attempt_id`, `attempt_question_id`, `answer` (`yes` | `no`), `answered_at`, timestamps. One current answer per attempt question. Use a separate history table if answer-change auditing is needed.

### 13.8 `attempt_question_reopens`
`id`, `attempt_id`, `attempt_question_id`, `opened_by_user_id`, `opened_at`, `closed_by_user_id` (nullable), `closed_at` (nullable), `status` (`open` | `closed`), `reason` (nullable), timestamps. Only unanswered questions are eligible after both extensions are exhausted.

### 13.9 `activity_logs`
`id`, `user_id` (nullable for system events), `action`, `subject_type`, `subject_id`, `description` or JSON `metadata`, `ip_address`, `created_at`.

Log at minimum: attempt reset, timer extension, question reopen, recovery closure, teacher account changes, question create/update/delete/reorder/activation, setting changes, SQL export. Never log passwords or secrets.

---

## 14. Routes and Responsibilities

Use named, RESTful routes. Apply role middleware and policies to every route, including Fetch endpoints.

| Area | Responsibilities |
|---|---|
| **Public student** | Entry screen · start/resume by normalized name · fetch attempt and question state · save answer · navigate · submit. Verify session/token binding and allowed state on every call. |
| **Admin** | Overview · question CRUD, ordering, activation · media upload/delete/preview · settings · teacher CRUD, status, password reset · attempt list/detail · reset · SQL export · activity log. |
| **Teacher** | Overview · attempt list and filters · attempt detail · reset · reopen selected unanswered questions · close recovery · relevant history. |

---

## 15. Visual Design System

**Direction: formal, restrained, institutional.** Deep navy authority, a single muted-gold accent, generous whitespace, thin borders, soft shadows, and calm typography. Nothing playful or decorative. The same system serves Admin, Teacher, and Student interfaces.

### 15.1 Language and layout

- `<html lang="ar" dir="rtl">`. Use logical properties (`ms-`, `me-`, `ps-`, `pe-`, `text-start`) rather than left/right.
- Mirror directional icons (chevrons, arrows) in RTL.
- Ensure mixed Arabic/English and numerals render correctly (use `<bdi>` or `dir="auto"` for user-supplied values).
- Use **Latin (0–9) digits** consistently for timers, counts, and tables.

### 15.2 Colour tokens

Define as CSS variables and map them into the Tailwind theme.

| Role | Token | Value |
|---|---|---|
| Primary (navy) | `--color-primary` | `#0F2A43` |
| Primary hover | `--color-primary-hover` | `#0B1F33` |
| Accent (muted gold) | `--color-accent` | `#B08D57` |
| Page background | `--color-bg` | `#F6F7F9` |
| Surface / card | `--color-surface` | `#FFFFFF` |
| Border | `--color-border` | `#E2E6EB` |
| Text | `--color-text` | `#1B2733` |
| Muted text | `--color-muted` | `#5B6B7B` |
| Success (`مستوفي` / `نعم`) | `--color-success` / bg | `#1E7F4F` / `#E7F5EC` |
| Danger (`غير مستوفي` / `لا`) | `--color-danger` / bg | `#B42318` / `#FDECEA` |
| Warning (`قيد الاختبار`) | `--color-warning` / bg | `#9A6700` / `#FEF6E0` |
| Neutral (`غير مجاب`) | `--color-neutral` / bg | `#64748B` / `#F1F5F9` |

Target WCAG AA contrast for all text. **Never communicate status by colour alone**: always pair it with a text label or icon.

### 15.3 Typography

| Use | Specification |
|---|---|
| Font family | **IBM Plex Sans Arabic** (fallbacks: Noto Sans Arabic, Tahoma, sans-serif). Self-host via local files or the package manager. |
| Display / page title | 28–32 px, weight 700, line-height 1.4 |
| Section heading | 20–22 px, weight 600 |
| Body | 16 px, weight 400, line-height 1.8 (Arabic needs generous leading) |
| Small / meta | 13–14 px, muted colour |
| Timer | Tabular numerals, 24–28 px, weight 600 |

### 15.4 Shape, spacing, elevation

- Spacing on a 4 px grid. Page container max width about 1200 px (student exam about 760 px for focus).
- Radius: 8 px controls, 12 px cards, 16 px modals.
- Borders: 1 px `--color-border`. Shadows: very soft (e.g. `0 1px 2px rgba(15,42,67,.06), 0 4px 16px rgba(15,42,67,.06)`).

### 15.5 Components

| Component | Guidance |
|---|---|
| **Buttons** | Primary (solid navy), Secondary (outlined), Danger (solid red), Ghost. 44 px minimum touch height. Visible focus ring in accent. |
| **Inputs** | 48 px height, clear label above, inline validation text in danger colour with an icon. |
| **Cards** | White surface, 1 px border, 12 px radius, optional gold top hairline for stat cards. |
| **Status badges** | Pill shape, tinted background, coloured text, **icon plus label**. |
| **Tables** | Sticky header, subtle row hover, zebra optional, responsive stacked layout on mobile. |
| **Modal** | Centered, 16 px radius, dimmed backdrop, focus trap, `Esc` to close, scroll inside body. |
| **Toasts** | Top-start corner, auto-dismiss, `role="status"` / `aria-live="polite"`. |
| **Answer buttons** | Two large, equal-width choices `نعم` / `لا`. Selected state fills with success or danger tint plus a check icon. |
| **Question navigator** | Numbered chips. Answered: green check. Current: navy ring. Unanswered: neutral. Locked: lock icon. |
| **Timer** | Fixed prominent badge. Turns warning colour in the last minute and shows the extension notice as a banner. |
| **Empty / error / loading** | Skeleton loaders, concise Arabic messages, always one clear next action. |

### 15.6 Screen layout guidance

- **Student entry:** centered card on the neutral background, logo or title, short instructions, one name field, one primary button.
- **Student exam:** top bar (identity + timer), centered question card, media above or below the text, answer buttons, bottom Previous/Next, and the numbered navigator in a horizontally scrollable strip on mobile.
- **Admin and Teacher:** right-side navigation rail (RTL start side) collapsing to a drawer on mobile, a top bar with account menu, and content in a card grid.

### 15.7 Motion and accessibility

- Subtle 150–200 ms transitions for modals, question changes, answer selection, and toasts. Never delay answering or navigation.
- Respect `prefers-reduced-motion`.
- Full keyboard navigation, visible focus states, semantic landmarks, labelled form controls, and sufficient hit targets.
- Responsive across desktop, tablet, and mobile from the first commit.

---

## 16. Security and Reliability

- CSRF protection on all state-changing requests. Validate every request on the server.
- Authentication middleware and backend role enforcement for Admin and Teacher.
- Secure password hashing. Rate-limit public start and sensitive endpoints.
- Bind student attempts to a secure session or token to prevent IDOR.
- Validate media MIME, size, and storage paths. Escape all user content on render.
- Use Eloquent or query-builder parameter binding. Never build SQL from untrusted input.
- Use transactions for: starting attempts, saving critical state, timer extension, finalization, and reset.
- Prevent duplicate attempts under concurrent starts and duplicate or inconsistent answers.
- Timer extension must be idempotent and concurrency-safe. Client time and local storage never override server timestamps.
- Reject answers to locked questions. Reject reopening of answered questions.
- Keep useful server logs without recording secrets.

---

## 17. Testing Requirements

Write automated tests alongside each feature. Minimum coverage:

| Area | Tests |
|---|---|
| **Auth and permissions** | Admin reaches Admin pages · Teacher blocked from Admin-only routes · Teacher reaches reporting and recovery · Student blocked from dashboards · deactivated Teacher cannot log in or act. |
| **Questions and snapshots** | CRUD, reorder, activate/deactivate · multiple media per question · new attempt includes only active questions · snapshots unchanged after edit, delete, or reorder. |
| **Student attempt** | Start with valid name · same normalized name resumes · completed attempt cannot restart without reset · concurrent starts create no duplicates · async answer save · answer change while editable · forward navigation blocked on the backend · refresh restores answers and timer. |
| **Timer and recovery** | Server-authoritative timer · first expiry grants exactly one extension · second grants exactly one · no third · concurrent expiry never exceeds 2 · all answered finalizes · unanswered after extension two → `awaiting_teacher` · Teacher reopens only unanswered · student answers only reopened questions · answered stay locked · Teacher closes recovery · recovery audited · completed attempt immutable without reset. |
| **Evaluation** | All `نعم` → `مستوفي` · any `لا` with all answered → `غير مستوفي` · incomplete → `قيد الاختبار` · no score or percentage exists · student never receives the result. |
| **Normalization** | `أ/إ/آ` and `ى/ي` variants and extra spaces resolve to one identity. |
| **Media** | Size limits (5 / 15 / 500 MB) and type validation enforced; unsafe files rejected. |
| **SQL export** | Respects submission-date range · exports only completed attempts · includes required snapshot data · excludes users and settings · imports cleanly with relationships intact · invalid ranges rejected. |

---

## 18. Delivery Plan

Work in reviewed phases, not one giant code generation. Planned window: **12 working days** (indicative allocation).

| Phase | Scope | Days |
|---|---|:---:|
| **1. Foundation** | Laravel + MySQL, Tailwind, Arabic RTL base layout and design tokens, authentication and roles, base layouts and navigation, initial Admin provisioning. | 1 |
| **2. Data and models** | Migrations, relationships, enums, question/media/attempt/snapshot/answer/reopen models, activity logging. | 1 |
| **3. Admin questions** | Question CRUD, multi-media upload and preview, ordering, activation, snapshot-safe deletion. | 2 |
| **4. Student exam** | Name entry, start/resume, snapshot creation, question display, async answers, mandatory navigation, manual submission and locking. | 2 |
| **5. Timer and recovery** | Authoritative timer, two extensions, `awaiting_teacher`, teacher reopening and closure, concurrency protections. | 2 |
| **6. Teacher dashboard** | Insights, results list, submission-date filter, detail modal, reset and reopen actions. | 2 |
| **7. Settings and export** | Settings UI, enable/disable, date-filtered SQL export, test import into a clean DB. | 1 |
| **8. Quality assurance** | Complete tests, responsive and RTL checks, upload security, timer edge cases, permission and audit review, setup and deployment docs. | 1 |

---

## 19. Codex Working Rules

1. Read this document fully before changing or creating code.
2. Treat approved requirements as rules, not suggestions.
3. Use Blade, Vanilla JS, and Tailwind only. No React, Vue, or Inertia.
4. Add nothing that contradicts the single-exam, Yes/No model.
5. No scores, percentages, or pass marks. No per-question timers.
6. Never exceed two automatic 2-minute extensions.
7. After the extensions, reopen only selected unanswered questions, never the whole exam.
8. Preserve snapshots and historical results.
9. Enforce every important rule on the backend.
10. Use migrations and seeders. Never hand-edit production schema.
11. Keep controllers small. Put complex logic in dedicated services.
12. Write tests as each critical feature lands.
13. Keep the interface Arabic RTL and responsive from the start.
14. Before implementing any unresolved requirement, identify it and ask. Do not invent business behavior.
15. After each phase, report: files changed, migrations added, tests run, and remaining decisions.
16. Do not call a feature complete unless backend behavior, UI, validation, and tests are all implemented.

---

## 20. Open Item

Only one item remains unconfirmed. It must not block the scaffold or any approved requirement.

| Item | Interim approach until confirmed |
|---|---|
| **First Admin provisioning** | Use a database seeder or Artisan command that reads credentials from environment variables, with a forced password change on first login. Do not build a public first-run setup page without confirmation. |

---

## 21. Definition of Done

The initial system is complete only when all of the following hold:

- [ ] Admin, Teacher, and Student experiences are implemented.
- [ ] Authentication and role permissions are enforced on the server.
- [ ] Admin manages ordered questions with multiple local media attachments (limits 5 / 15 / 500 MB).
- [ ] New attempts receive immutable question snapshots.
- [ ] Students start or resume by normalized name and answer `نعم` / `لا`.
- [ ] Answers save asynchronously and survive refresh.
- [ ] Mandatory-answer navigation is enforced on frontend and backend.
- [ ] The global timer is server-authoritative and cannot be reset by refreshing.
- [ ] Exactly two automatic 2-minute extensions are possible.
- [ ] After the second extension, unanswered questions require teacher intervention.
- [ ] Teachers can reopen only selected unanswered questions, and close recovery manually.
- [ ] Students see only a receipt confirmation, never the result.
- [ ] Every reset and recovery action is audited.
- [ ] Teacher modal shows complete historical question and answer details.
- [ ] Teacher date filter works by submission date.
- [ ] SQL export contains only the requested examination data and imports correctly.
- [ ] The UI is Arabic RTL, responsive, formal, and accessible.
- [ ] Automated tests cover the critical business rules and pass.
- [ ] Setup and deployment instructions are documented.

<div align="center">

**End of specification**

</div>
