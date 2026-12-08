\# Mini Quiz & Evaluation System

\## Complete Product Requirements and Technical Specification



**\*\*Document purpose:\*\*** Implementation specification for Codex in VS Code &#x20;

**\*\*Project status:\*\*** New project — build from scratch &#x20;

**\*\*Primary language:\*\*** Arabic (RTL) &#x20;

**\*\*Backend:\*\*** Laravel &#x20;

**\*\*Frontend:\*\*** Laravel Blade + Vanilla JavaScript + Tailwind CSS &#x20;

**\*\*Database:\*\*** MySQL &#x20;

**\*\*Date:\*\*** 2026-12-07



**---**



\# 1. Project Overview



Build a professional, responsive, Arabic-first Mini Quiz & Evaluation System. The system is an **\*\*evaluation checklist\*\***, not a traditional scored quiz.



The application has three main interfaces:



1\. **\*\*Admin Dashboard\*\*** — manages questions, media, examination settings, teacher accounts, and SQL exports.

2\. **\*\*Student Examination\*\*** — allows a student to enter their name and complete the examination without creating an account.

3\. **\*\*Teacher Dashboard\*\*** — provides insights, student results, detailed attempt review, and controlled recovery of unanswered questions after the allowed timer extensions have been used.



The system contains **\*\*one examination only\*\***. All students take the same examination and receive the same ordered set of active questions for their attempt.



\## 1.1 Main business rules



\- Every question has exactly two fixed answers: \`نعم\` and \`لا\`.

\- There are no points, percentages, weighted scores, or pass marks.

\- If every required question is answered \`نعم\`, the overall result is \`مستوفي\` (green).

\- If at least one required question is answered \`لا\`, the overall result is \`غير مستوفي\` (red).

\- An unfinished attempt is \`قيد الاختبار\` (yellow).

\- Students do not register or log in. They identify themselves by name.

\- A student may have only one active/normal attempt per normalized name. An unfinished attempt can be resumed by entering the same name.

\- Admin and Teacher accounts require authentication.

\- Both Admin and Teacher can reset attempts. Every reset must be recorded in the audit log.

\- A global timer applies to the entire examination. There are no per-question timers.

\- The system grants at most **\*\*two automatic extensions\*\***, each lasting **\*\*2 minutes\*\***. After the second extension expires, a teacher may reopen only the unanswered question(s), not the whole examination.



**---**



\# 2. Project Setup and Architecture



\## 2.1 Starting point



This is a **\*\*new Laravel project\*\***. Do not assume an existing repository, application, database, or legacy codebase.



Codex should first inspect the current workspace. If it is empty, scaffold a fresh Laravel application using the Laravel version and PHP version supported by the installed environment. Do not overwrite unrelated existing files without checking.



\## 2.2 Confirmed technology stack



\| Layer | Technology |

\|---|---|

\| Backend | Laravel |

\| Server-rendered UI | Blade |

\| Interactive behavior | Vanilla JavaScript |

\| Styling | Tailwind CSS |

\| Database | MySQL |

\| Charts | Chart.js |

\| Audio/video playback | Native HTML5 audio/video |

\| HTTP requests | Fetch API |

\| Media storage | Laravel local filesystem / Storage |

\| Language and layout | Arabic, RTL |

\| Authentication | Laravel authentication with role-based authorization |



**\*\*Do not introduce React, Inertia, Vue, or another frontend framework.\*\*** The confirmed frontend architecture is Blade + Vanilla JavaScript + Tailwind CSS.



Use Laravel's normal conventions, migrations, seeders, form requests, policies/middleware, services, and automated tests. Keep business logic out of Blade templates and avoid giant controllers.



\## 2.3 Suggested application organization



Use a maintainable structure similar to:



\- \`app/Models\`

\- \`app/Http/Controllers/Admin\`

\- \`app/Http/Controllers/Teacher\`

\- \`app/Http/Controllers/Student\`

\- \`app/Http/Requests\`

\- \`app/Services\`

\- \`app/Policies\`

\- \`app/Enums\` (if supported by the selected PHP/Laravel version)

\- \`resources/views/layouts\`

\- \`resources/views/admin\`

\- \`resources/views/teacher\`

\- \`resources/views/student\`

\- \`resources/js\`

\- \`resources/css\`

\- \`database/migrations\`

\- \`database/seeders\`

\- \`tests/Feature\`

\- \`tests/Unit\`



Create service classes for attempt lifecycle, timer/expiry handling, evaluation calculation, media handling, audit logging, and SQL export where appropriate.



**---**



\# 3. User Roles and Permissions



There are three user categories.



\## 3.1 Admin



Admin has full system-management permissions:



\- Access the Admin Dashboard.

\- Create, view, edit, activate/deactivate, reorder, and delete questions.

\- Upload, preview, replace, and remove question media.

\- Configure global examination settings.

\- Create, edit, deactivate, and reset Teacher accounts/passwords.

\- View all attempts and results.

\- Reset student attempts.

\- Export examination data as SQL.

\- View administrative activity logs.

\- Disable or enable the examination globally.



\## 3.2 Teacher



Teacher has limited reporting and student-attempt permissions:



\- Log in to the Teacher Dashboard.

\- View insights and examination results.

\- Filter and inspect student attempts.

\- Open student details in a modal.

\- View question-level answers and statuses.

\- Reset a student attempt.

\- After both automatic timer extensions are exhausted, reopen only selected unanswered question(s) for that student.

\- View relevant audit/history information.



Teacher must **\*\*not\*\*** be able to:



\- Access Admin Dashboard pages.

\- Manage questions or question media.

\- Change examination settings.

\- Create, edit, deactivate, or manage other Teacher accounts.

\- Access SQL export or system administration features unless a future requirement explicitly grants it.



Enforce permissions on the server using middleware, policies, or gates. Hiding buttons in the UI is not authorization.



\## 3.3 Student



\- No account, password, or registration.

\- Enters their name to start or resume an attempt.

\- Can view and answer only their own attempt.

\- Can answer \`نعم\` or \`لا\`.

\- Can navigate according to the mandatory-answer rules.

\- Can resume an unfinished attempt by entering the same normalized name.

\- Cannot access dashboards, other students' records, or administrative endpoints.



**---**



\# 4. Examination Structure and Question Management



\## 4.1 Single examination



The system contains one examination:



\- One question bank.

\- One shared set of global settings.

\- One ordered list of active questions.

\- All attempts belong to this examination.

\- No multiple-exam management is required in the initial version.



\## 4.2 Question fields



A question should support at least:



\- Question text/instructions (may be optional when media conveys the prompt).

\- Active/inactive status.

\- Sort order.

\- Created/updated timestamps.

\- Optional internal notes for Admin, not visible to students.



Question formats must support all of the following:



\- Text

\- Image

\- Audio

\- Video

\- Combinations of text and media

\- Multiple media attachments on the same question



Examples include text + image, text + audio, video + image, or text + image + audio.



\## 4.3 Question ordering



\- Questions appear in the exact order configured by Admin.

\- Do not randomize question order.

\- Admin can reorder questions.

\- Question numbers follow the configured order.

\- Each attempt must preserve its own question list/order snapshot.

\- Changes to the current question bank must not alter historical attempts.



\## 4.4 Question lifecycle and historical integrity



When a student starts an attempt, create a snapshot of the active questions for that attempt. The snapshot must preserve:



\- Stable source question ID/reference.

\- Question text/content at attempt start.

\- Display order.

\- Media references and the metadata needed to render the historical question.

\- Any other question content required for a meaningful historical report.



Editing, reordering, deactivating, or deleting a question later must not rewrite existing attempt snapshots.



Use soft deletes or another safe deletion strategy where useful. Do not permanently delete media that is still referenced by historical attempts.



**---**



\# 5. Question Media Management



\## 5.1 Storage



\- Store uploaded files locally using Laravel Storage.

\- Do not use a third-party cloud media provider in the initial version.

\- Use a separate \`question_media\` table; do not store an arbitrary list of media paths in one question column.

\- Store media using generated unique filenames, not user-supplied filenames as trusted paths.

\- Validate file type, extension, MIME type, and size on the server.

\- Prevent path traversal and unsafe file access.

\- Use protected delivery where appropriate; do not expose private files through guessable URLs.



\## 5.2 Supported media



\- Images: common safe web image formats.

\- Audio: common browser-supported audio formats.

\- Video: common browser-supported video formats.

\- Text: stored as question content, not as an uploaded media file.



The implementation should document the accepted formats and size limits in configuration or validation rules. Do not silently assume unlimited uploads.



\## 5.3 Admin media experience



\- Upload multiple files to one question.

\- Display a preview before saving/publishing.

\- Show each attachment's type and filename.

\- Allow removal/replacement.

\- Ensure deleting an attachment does not break an existing attempt snapshot.



\## 5.4 Student media experience



\- Render media responsively.

\- Use native HTML5 audio/video controls.

\- Keep media within the question container.

\- Preserve aspect ratio for images and video.

\- Provide accessible labels and fallback text where practical.

\- Avoid autoplay with sound.



**---**



\# 6. Student Examination Experience



\## 6.1 Entry screen



The first student screen contains:



\- Arabic system title/instructions.

\- Student name input.

\- Start/Continue button.

\- Clear validation messages.



When the student submits their name:



1\. Normalize the name consistently (trim whitespace, normalize repeated spaces, and apply a documented Unicode/Arabic normalization policy).

2\. Check whether an unfinished attempt exists for that normalized identity.

3\. If an unfinished attempt exists, offer to resume it.

4\. If a completed attempt exists and has not been reset, prevent a new attempt.

5\. Otherwise create a new attempt and snapshot the active questions.



**\*\*Identity limitation:\*\*** name-only identification cannot reliably distinguish two different people with the same name. Implement normalization and uniqueness carefully, and document this limitation. Do not pretend name-only identity is equivalent to verified authentication.



\## 6.2 Examination screen



Display one question at a time without a full page reload.



The screen should contain:



\- Student name or a minimal identity indicator.

\- Prominent global countdown timer.

\- Current question number and total count.

\- Question text and all associated media.

\- Two answer controls: \`نعم\` and \`لا\`.

\- Previous and Next controls.

\- Numbered question navigation.

\- Answered/unanswered visual indicators.

\- Submit control only when submission is permitted by the rules.



Use Vanilla JavaScript and Fetch API for answer saving and navigation-related requests. Do not reload the entire page when changing questions.



\## 6.3 Answer rules



\- Every question has exactly two possible answers: \`نعم\` and \`لا\`.

\- Selecting an answer saves it automatically.

\- Save asynchronously without reloading the page.

\- Display a saving/saved/error state.

\- A question with a saved answer gets a green check/flag in the question navigation.

\- A question without an answer is visibly marked as unanswered.

\- Students may change any previous answer while that question is currently editable.

\- Changes must be persisted on the server.

\- The server is the source of truth; never trust only client-side state.



\## 6.4 Mandatory navigation



\- The Next button is unavailable until the current question has a successfully saved answer.

\- Forward numbered navigation is blocked if the current question is unanswered.

\- Previous navigation remains available.

\- If the student attempts to move forward without answering, show:



\`يرجى الإجابة عن السؤال أولاً للمتابعة.\`



\- Enforce the same rules on the backend. A student must not bypass them by manually calling endpoints.

\- A network/save failure must not be treated as a successful answer. Keep the student on the question and show a clear retry message.



\## 6.5 Manual submission



Before the timer expires, the student may submit only when all required questions in the attempt have saved answers.



Show a confirmation dialog before final submission. Once successfully submitted:



\- Lock all answers.

\- Set the submission timestamp.

\- Calculate the overall result.

\- Prevent further student edits unless an authorized reset/reopen workflow applies.



**---**



\# 7. Global Timer, Automatic Extensions, and Teacher Reopening



This section is a critical business rule and must be implemented carefully.



\## 7.1 One global timer



\- There is one timer for the entire examination.

\- No per-question timers.

\- Admin configures the original duration (for example, 30 minutes).

\- Timer starts when the student starts the examination.

\- Timer continues while navigating between questions.

\- Timer must not reset on refresh, browser close, reconnect, or resume.

\- Laravel stores authoritative timestamps.

\- The browser countdown is only a display; the server validates every operation against the official timestamps.



Suggested attempt fields:



\- \`started_at\`

\- \`original_expires_at\`

\- \`current_expires_at\`

\- \`extension_count\`

\- \`final_expired_at\` (if applicable)

\- \`submitted_at\`



\## 7.2 Two automatic extensions only



When the original timer reaches zero:



1\. If the attempt is eligible for an automatic extension and \`extension_count\` is 0, add exactly 2 minutes.

2\. Show this Arabic message:



&#x20;  \`تم تمديد وقت الاختبار لمدة دقيقتين إضافيتين.\`



3\. Increment \`extension_count\`.

4\. When that extension expires, if \`extension_count\` is 1, add the second and final 2-minute extension.

5\. Show the same extension message.

6\. Increment \`extension_count\` to 2.

7\. No third automatic extension is allowed.



The maximum automatic extension is therefore **\*\*4 minutes total\*\***, split into two separate 2-minute extensions.



The extension must be applied by the server, not by JavaScript. Repeated requests, refreshes, duplicate jobs, or race conditions must never grant more than two extensions.



\## 7.3 After the second extension expires



If unanswered questions still exist after the second 2-minute extension:



\- Do not grant another automatic extension.

\- Do not silently mark the attempt as a completed evaluation.

\- Do not allow the student to reopen the whole examination.

\- Keep the attempt in an unfinished/teacher-action-required state.

\- Lock questions that already have saved answers.

\- Identify the unanswered questions clearly in the Teacher Dashboard.

\- Notify the student in Arabic that the attempt requires teacher assistance. Suggested wording:



&#x20; \`انتهى الوقت المسموح. يرجى التواصل مع المعلم لاستكمال الأسئلة غير المجابة.\`



\- The teacher may reopen **\*\*only the specific unanswered question(s)\*\*** for that student.



If all questions have been answered by the time the second extension expires, the system may finalize the attempt normally and calculate its result.



\## 7.4 Teacher-only question reopening



Teacher reopening is a narrowly scoped recovery action, not a new exam attempt and not a full timer reset.



Requirements:



\- Only an authenticated, authorized Teacher or Admin can perform this action.

\- The attempt must have exhausted both automatic extensions and still contain unanswered questions.

\- The teacher selects one or more unanswered questions to reopen.

\- Only the selected unanswered question(s) become editable.

\- Previously answered questions remain locked.

\- The student cannot navigate to, edit, or overwrite any other question during this recovery opportunity.

\- The student can submit an answer only for the reopened question(s).

\- The server validates that every submitted answer belongs to a question currently reopened for that exact attempt.

\- The teacher can close the reopening opportunity.

\- Record who reopened the question(s), which question IDs were reopened, when it happened, and when the opportunity was closed.

\- A student must not be able to request or perform this action independently.



**\*\*Important implementation note:\*\*** the precise duration/expiry policy for a teacher-opened question has not been specified. Do not invent a new automatic duration. Implement the teacher-controlled open/close state and keep any optional time limit configurable only after product confirmation. Until a time limit is explicitly approved, the teacher must explicitly close the recovery opportunity.



\## 7.5 Attempt status during recovery



Use an explicit internal state such as \`awaiting_teacher\` / \`teacher_reopened\` rather than overloading a normal completed state.



Suggested lifecycle:



\- \`in_progress\`

\- \`awaiting_teacher\` (both automatic extensions used; unanswered questions remain)

\- \`teacher_reopened\`

\- \`completed\`

\- \`reset\` (or a reset event/state represented through attempt history)



The user-facing Arabic status for an unfinished attempt remains \`قيد الاختبار\`. The dashboard may show a secondary indicator such as \`يتطلب تدخل المعلم\` for clarity.



\## 7.6 Race conditions and reliability



\- Use database transactions and row-level locking where necessary when processing expiry and extensions.

\- Make extension processing idempotent.

\- Ensure two concurrent requests cannot grant the same extension twice or exceed the limit.

\- Every answer-save endpoint must check the server's current attempt state and allowed question IDs.

\- A background scheduler/job may process expired attempts, but endpoints must also safely detect and process expiry. Correctness must not depend only on the browser remaining open.



**---**



\# 8. Attempt Resume, Reset, and History



\## 8.1 Resume



\- Student can resume an unfinished attempt by entering the same normalized name.

\- Resume restores saved answers and the exact question snapshot/order.

\- Timer continues from server timestamps.

\- Refreshing or reopening the browser does not reset the timer or extension count.

\- If the attempt is awaiting teacher action, show the appropriate Arabic message and do not allow unrestricted navigation.



\## 8.2 One attempt rule



\- One normal attempt per normalized student name.

\- A completed attempt prevents another attempt under the same normalized name unless an authorized Admin/Teacher reset occurs.

\- Do not use browser local storage as the authoritative identity or attempt record.



\## 8.3 Reset permissions



Both Admin and Teacher can reset a student's attempt.



Reset must:



\- Require an explicit confirmation.

\- Require a reason if practical.

\- Be authorized on the backend.

\- Be recorded in the audit log with actor, role, target student/attempt, timestamp, and reason.

\- Preserve historical information rather than silently erasing the prior attempt.



Recommended behavior: preserve the old attempt as history and create a new attempt when the student starts again. Do not destroy historical answers or snapshots during reset.



**---**



\# 9. Evaluation and Status Rules



The system is an evaluation checklist, not a scored quiz.



\## 9.1 Per-question status



\| Answer | Display status | Color |

\|---|---|---|

\| \`نعم\` | Answered / compliant | Green |

\| \`لا\` | Answered / non-compliant | Red |

\| No saved answer | \`غير مجاب\` | Neutral or warning |



Suggested Arabic labels:



\- \`تمت الإجابة\`

\- \`غير مجاب\`



\## 9.2 Overall attempt status



\| Condition | Arabic label | Color |

\|---|---|---|

\| Every required question answered \`نعم\` | \`مستوفي\` | Green |

\| At least one answer is \`لا\`, and all required questions are answered | \`غير مستوفي\` | Red |

\| Attempt is not complete | \`قيد الاختبار\` | Yellow |



Do not calculate a percentage, score, grade, or pass mark.



Do not finalize a partially answered attempt as \`مستوفي\` or \`غير مستوفي\`. The result is determined only after all required questions have answers.



**---**



\# 10. Admin Dashboard



Build a professional Arabic RTL Admin Dashboard.



\## 10.1 Dashboard overview



Include useful summary cards, such as:



\- Total attempts/students.

\- Completed attempts.

\- In-progress attempts.

\- Awaiting teacher action.

\- \`مستوفي\` count.

\- \`غير مستوفي\` count.



Charts may use Chart.js where they provide useful insight. Avoid decorative or misleading statistics.



\## 10.2 Question management



Admin can:



\- List questions with order and active state.

\- Create a question.

\- Edit question text and metadata.

\- Add multiple media attachments.

\- Preview attachments.

\- Reorder questions.

\- Activate/deactivate a question.

\- Delete a question safely.

\- See validation errors clearly.



Changes affect future attempts only. Existing attempt snapshots must remain unchanged.



\## 10.3 Examination settings



Admin can configure:



\- Original global examination duration.

\- Examination enabled/disabled state.

\- Any other explicitly approved global behavior settings.



The maximum extension policy is fixed by the confirmed requirement:



\- Two extensions maximum.

\- Each extension is two minutes.

\- No Admin setting should accidentally permit unlimited extensions.



Examination is available at all times by default. There are no scheduled opening/closing dates. Admin can disable the entire examination through a general setting.



\## 10.4 Teacher account management



Admin can:



\- Create Teacher accounts.

\- Edit Teacher account details.

\- Deactivate/reactivate Teacher accounts.

\- Reset Teacher passwords.

\- View account status.



Use secure password hashing and enforce account status during login and authorization.



\## 10.5 SQL export



Admin can export **\*\*examination data only\*\*** as a downloadable \`.sql\` file.



Export page requirements:



\- Start date.

\- End date.

\- Date filtering is based on **\*\*attempt submission date\*\***.

\- Export completed attempts within the selected range.

\- Include student names, attempt records, answers, question references/snapshots, and overall results.

\- Preserve primary keys, foreign keys, and relationships so the data can be imported consistently.

\- Include the relevant question snapshot/media metadata required for historical meaning.

\- Exclude Admin accounts, Teacher accounts, authentication data, and unrelated system settings.



Implementation requirements:



\- Generate valid SQL with proper escaping.

\- Use transactions or appropriate import-safe statements.

\- Handle foreign-key order correctly.

\- Avoid SQL injection through date/filter inputs.

\- Do not build SQL by concatenating untrusted user input.

\- Stream large exports when appropriate.

\- Clearly state the selected date range in the UI and export metadata.



**---**



\# 11. Teacher Dashboard



\## 11.1 Overview and insights



Provide a concise dashboard with:



\- Total students/attempts.

\- Completed attempts.

\- In-progress attempts.

\- Attempts awaiting teacher action.

\- Count of \`مستوفي\`.

\- Count of \`غير مستوفي\`.

\- Useful date-based statistics/charts.



\## 11.2 Student/attempt listing



Display student names and their current attempt status using the agreed colors:



\- Green: \`مستوفي\`

\- Red: \`غير مستوفي\`

\- Yellow: \`قيد الاختبار\`



Include date filters. The exact field(s) for the teacher date filter have not been finalized; implement a clear filter structure and avoid assuming that it must match the Admin SQL export filter. A reasonable initial option is filtering by attempt creation/start date and/or submission date, but confirm the final UI behavior before treating it as fixed.



\## 11.3 Student detail modal



Clicking a student/attempt opens a modal without a full page reload.



Display:



\- Student name.

\- Attempt ID/reference.

\- Current overall status.

\- Start time.

\- Original expiry time and current expiry time where relevant.

\- Extension count.

\- Submission time, if completed.

\- Duration/elapsed time.

\- Every question in the original attempt order.

\- Question text and historical media.

\- Student answer (\`نعم\` / \`لا\`) or \`غير مجاب\`.

\- Per-question status/color.

\- Progress count, answered count, and unanswered count.

\- Any teacher-recovery state and history.



For an in-progress or awaiting-teacher attempt, make unanswered questions obvious.



\## 11.4 Reopen unanswered question(s)



In the attempt detail modal, show a teacher action when the attempt has exhausted both extensions and still has unanswered questions.



Teacher workflow:



1\. Open the attempt details.

2\. Review unanswered questions.

3\. Select only the unanswered question(s) to reopen.

4\. Confirm the action.

5\. The student can now answer only those selected questions.

6\. Previously answered questions remain locked.

7\. Teacher closes the recovery opportunity when appropriate.

8\. The system finalizes the result once all required questions are answered and the recovery opportunity is closed.



The backend must validate all of these conditions. Do not rely on modal visibility or JavaScript state.



**---**



\# 12. Database Design Proposal



The following is a suggested normalized schema. Adjust names and details to Laravel conventions, but preserve the business rules and relationships.



\## 12.1 \`users\`



For Admin and Teacher accounts.



Suggested columns:



\- \`id\`

\- \`name\`

\- \`username\` (unique)

\- \`password\`

\- \`role\` (\`admin\`, \`teacher\`)

\- \`is_active\`

\- \`created_at\`

\- \`updated_at\`



Use secure password hashing. Never store plain-text passwords.



\## 12.2 \`questions\`



Suggested columns:



\- \`id\`

\- \`content\` (text/long text)

\- \`is_active\`

\- \`sort_order\`

\- \`admin_notes\` (nullable)

\- \`created_at\`

\- \`updated_at\`

\- \`deleted_at\` (optional soft delete)



\## 12.3 \`question_media\`



Suggested columns:



\- \`id\`

\- \`question_id\`

\- \`media_type\` (\`image\`, \`audio\`, \`video\`)

\- \`disk\`

\- \`file_path\`

\- \`original_name\`

\- \`mime_type\`

\- \`file_size\`

\- \`sort_order\`

\- \`created_at\`

\- \`updated_at\`



Use a foreign key to \`questions\`. Historical snapshots must retain enough media metadata/references to render old attempts safely.



\## 12.4 \`exam_settings\`



A single-row settings table or a controlled key/value settings model.



Suggested fields:



\- \`id\`

\- \`duration_minutes\`

\- \`is_enabled\`

\- \`created_at\`

\- \`updated_at\`



The extension count and extension duration are fixed business rules (2 extensions × 2 minutes), not arbitrary unlimited user settings.



\## 12.5 \`exam_attempts\`



Suggested columns:



\- \`id\`

\- \`student_name\`

\- \`normalized_student_name\`

\- \`status\` (\`in_progress\`, \`awaiting_teacher\`, \`teacher_reopened\`, \`completed\`)

\- \`started_at\`

\- \`original_expires_at\`

\- \`current_expires_at\`

\- \`extension_count\` (0–2)

\- \`final_expired_at\` (nullable)

\- \`submitted_at\` (nullable)

\- \`overall_result\` (nullable; \`compliant\`, \`non_compliant\` after completion)

\- \`created_at\`

\- \`updated_at\`



Add appropriate indexes, including an index/constraint strategy for normalized identity and active attempt lookup. The exact uniqueness strategy must account for preserving historical attempts after resets.



\## 12.6 \`attempt_questions\`



Snapshot of the question list for each attempt.



Suggested columns:



\- \`id\`

\- \`attempt_id\`

\- \`source_question_id\` (nullable if source is later deleted)

\- \`question_text_snapshot\`

\- \`sort_order\`

\- \`media_snapshot\` (JSON or normalized snapshot table; choose a robust approach)

\- \`created_at\`

\- \`updated_at\`



This table protects historical order and content from later Admin changes.



\## 12.7 \`attempt_answers\`



Suggested columns:



\- \`id\`

\- \`attempt_id\`

\- \`attempt_question_id\`

\- \`answer\` (\`yes\`, \`no\`)

\- \`answered_at\`

\- \`created_at\`

\- \`updated_at\`



Enforce one current answer per attempt question. If answer-change history is required for auditing, use a separate history table rather than losing the current answer model.



\## 12.8 \`attempt_question_reopens\`



Track teacher-controlled reopening.



Suggested columns:



\- \`id\`

\- \`attempt_id\`

\- \`attempt_question_id\`

\- \`opened_by_user_id\`

\- \`opened_at\`

\- \`closed_by_user_id\` (nullable)

\- \`closed_at\` (nullable)

\- \`status\` (\`open\`, \`closed\`)

\- \`reason\` (nullable)

\- \`created_at\`

\- \`updated_at\`



Only questions without a saved answer should be eligible for reopening after the two extensions have been exhausted.



\## 12.9 \`activity_logs\`



Suggested columns:



\- \`id\`

\- \`user_id\` (nullable for system events)

\- \`action\`

\- \`subject_type\`

\- \`subject_id\`

\- \`description\` or structured \`metadata\` JSON

\- \`ip_address\` (where appropriate)

\- \`created_at\`



Log at minimum:



\- Attempt reset.

\- Timer extension processing.

\- Teacher/Admin question reopening.

\- Recovery closure.

\- Teacher account creation/update/deactivation/password reset.

\- Question create/update/delete/reorder/activation changes.

\- Global setting changes.

\- SQL export generation.



Do not log passwords or sensitive authentication secrets.



**---**



\# 13. Backend API / Route Responsibilities



Use named routes and RESTful conventions where practical. The exact URI names may be chosen during implementation, but keep the boundaries clear.



\## 13.1 Public student routes



\- Display student entry screen.

\- Start or resume an attempt.

\- Fetch current attempt/question state.

\- Save an answer.

\- Navigate/fetch question content.

\- Submit completed attempt.

\- Resume attempt by normalized name.



Every student endpoint must verify attempt ownership/session binding and allowed attempt state. Do not expose sequential IDs as the only authorization mechanism.



\## 13.2 Admin routes



\- Dashboard overview.

\- Question CRUD.

\- Question ordering.

\- Question activation/deactivation.

\- Media upload/delete/preview.

\- Examination settings.

\- Teacher account CRUD/status/password reset.

\- Attempt listing/detail.

\- Attempt reset.

\- SQL export.

\- Activity log listing.



\## 13.3 Teacher routes



\- Dashboard overview.

\- Attempt listing and filters.

\- Attempt detail.

\- Attempt reset.

\- Reopen selected unanswered question(s).

\- Close recovery opportunity.

\- Relevant activity history.



Apply role middleware and policy checks to every route, including AJAX/Fetch endpoints.



**---**



\# 14. Arabic UI/UX Requirements



The entire user-facing system must be Arabic-first.



\## 14.1 Language and direction



\- Arabic labels, buttons, navigation, validation, notifications, and empty states.

\- Set document language to Arabic and direction to RTL.

\- Ensure mixed Arabic/English values render correctly.

\- Use a suitable Arabic font with consistent typography.

\- Use correct RTL spacing, icons, alignment, and responsive behavior.



\## 14.2 Visual style



The design should be:



\- Formal and professional.

\- Clean and modern.

\- Consistent across Admin, Teacher, and Student interfaces.

\- Responsive on desktop, tablet, and mobile.

\- Smoothly animated without excessive motion.

\- Accessible, with clear contrast and keyboard focus states.



Use a coherent design system for:



\- Colors and semantic statuses.

\- Typography scale.

\- Buttons and inputs.

\- Cards and tables.

\- Modals.

\- Alerts/toasts.

\- Loading and saving indicators.

\- Empty/error states.



Status colors must be consistent:



\- Green: \`مستوفي\` / \`نعم\`

\- Red: \`غير مستوفي\` / \`لا\`

\- Yellow: \`قيد الاختبار\` / awaiting action

\- Neutral: unanswered or unavailable



Do not communicate status by color alone; always show a text label or icon too.



\## 14.3 Motion



Use subtle transitions for:



\- Page sections.

\- Modal open/close.

\- Question transitions.

\- Answer selection.

\- Toast notifications.

\- Loading states.



Respect \`prefers-reduced-motion\`. Do not add animation that delays answering or navigation.



**---**



\# 15. Security, Validation, and Reliability



\- Use Laravel CSRF protection for state-changing requests.

\- Validate every request server-side.

\- Use authentication middleware for Admin and Teacher.

\- Enforce role-based access on the backend.

\- Hash passwords securely.

\- Rate-limit public name/start endpoints and sensitive operations.

\- Protect student attempts from IDOR by binding attempts to a secure session/token mechanism in addition to name lookup.

\- Never trust a student-supplied attempt ID alone.

\- Validate media MIME types, sizes, and storage paths.

\- Escape user-provided content when rendering.

\- Use Eloquent/query builder parameter binding; do not concatenate untrusted SQL.

\- Use database transactions for starting attempts, saving critical state, timer extension, finalization, and reset.

\- Prevent duplicate attempts under concurrent start requests.

\- Prevent duplicate answers or inconsistent answer state.

\- Make timer extension processing idempotent and concurrency-safe.

\- Do not let client time, local storage, or JavaScript override server timestamps.

\- Do not permit answers to locked questions.

\- Do not permit reopening answered questions through the teacher recovery endpoint.

\- Keep useful server logs without recording secrets.



**---**



\# 16. Testing Requirements



Create automated tests for business-critical behavior. At minimum:



\## 16.1 Authentication and permissions



\- Admin can access Admin Dashboard.

\- Teacher cannot access Admin-only pages or endpoints.

\- Teacher can access permitted reporting and recovery actions.

\- Student cannot access either dashboard.

\- Deactivated Teacher cannot log in or perform actions.



\## 16.2 Question and snapshot behavior



\- Admin can create/edit/reorder/activate/deactivate questions.

\- Multiple media attachments can be associated with one question.

\- Student sees only active questions when a new attempt starts.

\- Existing attempt snapshots do not change after question edits, deletion, or reordering.



\## 16.3 Student attempt behavior



\- Student can start with a valid name.

\- Same normalized name resumes an unfinished attempt.

\- Completed attempt cannot start again without reset.

\- Two concurrent start requests do not create duplicate active attempts.

\- Answers save asynchronously through backend endpoints.

\- Student can change an answer while the question is editable.

\- Student cannot move forward from an unanswered question.

\- Backend blocks navigation/answer manipulation that violates the rules.

\- Refresh/resume restores answers and timer state.



\## 16.4 Timer and recovery behavior



\- Original timer is authoritative on the server.

\- First expiry grants exactly one 2-minute extension.

\- Second expiry grants exactly one final 2-minute extension.

\- No third extension is possible.

\- Repeated/concurrent expiry requests cannot increase extension count above 2.

\- If all questions are answered, attempt can be finalized.

\- If unanswered questions remain after extension two, attempt becomes \`awaiting_teacher\`.

\- Teacher can reopen only unanswered question(s).

\- Student can answer only currently reopened question(s).

\- Previously answered questions remain locked.

\- Teacher can close recovery.

\- Recovery actions are audited.

\- A completed attempt cannot be modified without an authorized reset/recovery flow.



\## 16.5 Evaluation behavior



\- All \`نعم\` → \`مستوفي\`.

\- At least one \`لا\`, with all questions answered → \`غير مستوفي\`.

\- Incomplete attempt → \`قيد الاختبار\`.

\- No percentage or numeric score is calculated.



\## 16.6 Export behavior



\- SQL export respects the selected submission-date range.

\- Only completed attempts in the range are exported.

\- Export includes required attempt and snapshot data.

\- Export excludes users and unrelated settings.

\- SQL is valid and importable with relationships preserved.

\- Invalid date ranges are rejected.



**---**



\# 17. Implementation Plan



Work in phases. Do not attempt to build the entire application in one unreviewed code-generation step.



\## Phase 1 — Project foundation



\- Create the Laravel project.

\- Configure environment and MySQL.

\- Install/configure Tailwind.

\- Set up Arabic RTL base layout.

\- Add authentication and roles.

\- Create base layouts and navigation.

\- Add seeders for initial Admin provisioning.



\## Phase 2 — Database and core models



\- Create migrations and relationships.

\- Add enums/constants for statuses and answer values.

\- Add question and media models.

\- Add attempt and snapshot models.

\- Add answer and reopening models.

\- Add activity logging.



\## Phase 3 — Admin question management



\- Build question list and CRUD.

\- Implement multiple media uploads and previews.

\- Implement question ordering.

\- Implement activation/deactivation.

\- Add snapshot-safe deletion behavior.



\## Phase 4 — Student examination



\- Build name entry and start/resume flow.

\- Create attempt snapshots.

\- Build question display.

\- Implement answer selection and asynchronous saving.

\- Implement mandatory navigation and question flags.

\- Implement manual submission and result locking.



\## Phase 5 — Timer and recovery



\- Implement server-authoritative global timer.

\- Implement two 2-minute automatic extensions.

\- Implement \`awaiting_teacher\` state.

\- Implement teacher-only reopening of selected unanswered questions.

\- Implement recovery close/finalization.

\- Add concurrency and idempotency protections.



\## Phase 6 — Teacher Dashboard



\- Build insights and result listing.

\- Add date filters.

\- Build student detail modal.

\- Show snapshots, answers, progress, and timer history.

\- Add reset and controlled question reopening actions.



\## Phase 7 — Export and settings



\- Build global settings UI.

\- Add examination enable/disable.

\- Implement date-filtered SQL export.

\- Test SQL import into a clean database.



\## Phase 8 — Quality assurance



\- Complete automated tests.

\- Test responsive layouts.

\- Test Arabic RTL on mobile and desktop.

\- Test file upload security.

\- Test timer edge cases and network interruptions.

\- Review permissions and audit logs.

\- Add setup/deployment documentation.



**---**



\# 18. Codex Working Instructions



Codex should follow these rules throughout development:



1\. Read this document fully before changing or creating code.

2\. Treat confirmed requirements in this document as product rules, not suggestions.

3\. Do not introduce React or Inertia; use Blade, Vanilla JavaScript, and Tailwind.

4\. Do not add features that contradict the single-examination, Yes/No evaluation model.

5\. Do not implement scores, percentages, or pass marks.

6\. Do not implement per-question timers.

7\. Do not allow more than two automatic 2-minute extensions.

8\. Do not reopen the whole exam after the extensions are exhausted. Teacher recovery is limited to selected unanswered questions.

9\. Preserve attempt snapshots and historical results.

10\. Enforce all important rules on the backend, not only in JavaScript.

11\. Use migrations and seeders; do not manually edit production database structure.

12\. Use small, maintainable controllers and dedicated services for complex business logic.

13\. Write automated tests for each critical feature as it is implemented.

14\. Keep the interface Arabic RTL and responsive from the beginning.

15\. Before implementing an unresolved requirement, identify it and ask for clarification rather than inventing business behavior.

16\. After each phase, summarize files changed, migrations added, tests run, and any remaining decisions.

17\. Do not claim a feature is complete unless its backend behavior, UI, validation, and tests are implemented.



**---**



\# 19. Remaining Product Decisions / Clarifications



These items were not fully finalized in the requirements discussion. Codex should not silently invent them.



1\. **\*\*Teacher date filter:\*\*** Should it filter by attempt creation/start date, submission date, or offer both?

2\. **\*\*Teacher recovery duration:\*\*** Should a reopened question remain available until the teacher closes it, or should a future configurable time limit be introduced? Until confirmed, implement explicit teacher-controlled open/close without inventing a timer.

3\. **\*\*Student feedback after completion:\*\*** Should students see the overall result (\`مستوفي\` / \`غير مستوفي\`) immediately, or only a submission confirmation?

4\. **\*\*First Admin account provisioning:\*\*** Preferred initial setup method (Artisan command/seeder or a protected first-run setup flow).

5\. **\*\*Media limits:\*\*** Confirm maximum image/audio/video file sizes and accepted formats before production deployment.

6\. **\*\*Name normalization:\*\*** Confirm whether Arabic letter normalization (for example, handling أ/إ/آ and ى/ي) should be applied, since it can merge names that users consider different.



These clarifications should not block the initial project scaffold, database foundation, or implementation of already confirmed requirements.



**---**



\# 20. Definition of Done



The initial system is complete only when:



\- Admin, Teacher, and Student experiences are implemented.

\- Admin and Teacher authentication and permissions work on the server.

\- Admin can manage ordered questions and multiple local media attachments.

\- New attempts receive immutable question snapshots.

\- Students can start/resume by name and answer \`نعم\` / \`لا\`.

\- Answers save asynchronously and survive refresh.

\- Mandatory-answer navigation is enforced on frontend and backend.

\- The global timer is server-authoritative and cannot be reset by refreshing.

\- Exactly two automatic 2-minute extensions are possible.

\- After the second extension, unanswered questions require teacher intervention.

\- Teacher can reopen only selected unanswered questions, and no other question becomes editable.

\- Every reset and recovery action is audited.

\- Evaluation statuses follow the exact rules in this document.

\- Teacher modal shows complete historical question/answer details.

\- Admin SQL export contains only the requested examination data and imports correctly.

\- The application is Arabic RTL, responsive, professional, and accessible.

\- Automated tests cover critical business rules and pass.

\- Setup and deployment instructions are documented.



**\*\*End of specification.\*\***
