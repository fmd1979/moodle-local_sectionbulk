# Changelog

## 1.3.2 - 2026-12-06
- Added explicit policies for active Quiz attempts: skip, apply timing, or submit pending attempts with saved responses.
- Forced submission uses Moodle quiz APIs and checks the reviewed attempt IDs.
- Existing limits and user/group overrides remain protected.

## 1.3.1 - 2026-12-06
- Added Quiz time limit operation, preserving existing limits by default.
- Explicit overwrite option; skips active attempts and preserves overrides.

## 1.3.0 - 2026-12-06
- Added bulk Lesson activity time-limit management.
- By default, only Lesson activities with no time limit (`timelimit = 0`) are changed.
- Existing Lesson time limits are shown in Preview and preserved unless overwrite is explicitly enabled.
- Added Lesson targeting by all activities, exact name, activity ID number and optional section number.
- Added safety handling for Lesson activities that allow offline attempts; these are skipped because Moodle does not allow offline attempts together with a time limit.
- User/group Lesson time-limit overrides are reported and are never modified by this operation.
- Added PHPUnit coverage for disabled, existing, overwrite and offline-attempt Lesson scenarios.
- Declared Moodle 5.3 LTS support.


## 1.2.2 - 2026-09-30
- Moved the global Preview button outside the Quiz target collapsible section.
- Preview now renders as a general form action for both section and quiz operations.

## 1.2.1 - 2026-09-30
- Added section target mode for all regular sections in each selected course.
- Added multiple section numbers and ranges, e.g. `1,2,4-7`.
- Preserved exact-name targeting and single-section targeting.
- Preview lists each affected section separately before applying.

## 1.2.0 - 2026-09-29
- Prepared public GitHub/Marketplace structure.
- Added Moodle Plugin CI matrix for Moodle 4.3, 4.5, 5.0, 5.1 and 5.2.
- Added PHPUnit coverage for key section and quiz bulk behaviours.
- Added issue templates, CODEOWNERS, contribution/security/release guidance.
- Added tag-driven installable ZIP builder.
- Added risk flags to the management capability.

## 1.1.0 - 2026-09-29
- Added bulk Quiz management, dates, attempts and grading methods.
- Added Highest grade enforcement for multi-attempt quizzes.
- Added SiteEcuador · Msg. Franklin Moya credits and Privacy API.

## 1.0.0 - 2026-09-25
- Initial bulk section operations and mandatory preview workflow.
