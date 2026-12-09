# Next Task

**This file always contains exactly one actionable development task — the next thing to do, right now.** Claude updates this file at the end of every development session per [AI_DEVELOPMENT_GUIDE.md § Definition of Done](docs/AI_DEVELOPMENT_GUIDE.md#definition-of-done-before-moving-to-the-next-task). Read this file first, before [MASTER_IMPLEMENTATION_PLAN.md](MASTER_IMPLEMENTATION_PLAN.md), when picking up work — it's the single-task version of that document's broader tracker.

**To actually start the session:** copy [CLAUDE_SESSION_TEMPLATE.md](CLAUDE_SESSION_TEMPLATE.md) and fill in its Session Information, Objective, and other sections using the task below.

---

## Task

**Sprint 3, Task 3 — Exercise endpoints: `GET /exercises` (search/filter), `GET /exercises/{id}`, `POST /exercises` (custom).**

Tasks 1 (tables and models, #15) and 2 (150-exercise seeder) are done.

## Context

- Task row: [TASK_BREAKDOWN.md § Sprint 3](docs/TASK_BREAKDOWN.md#sprint-3--workout-engine--exercise-library), Task 3
- Validate with the `MuscleGroup` and `Equipment` enums
- Custom exercises are private to their creator; two users may use the same name, so their slugs must be made unique and must not take a library slug
- The exercise content still needs review by someone who knows training before it reaches users
- Backend tests run in GitHub Actions, not on the local Windows machine
- Open items outside this task:
  - Production has not run the Sprint 3 migrations or the seeder (`php artisan db:seed --force`)
  - The institutional WAF blocks `PATCH`/`PUT` and replaces `422` responses with a `404` page
  - Staging (Sprint 1, Task 8) is not provisioned
  - Mobile CI is pinned to Flutter 3.47.2 until the app moves to `package:material_ui`

## Primary Documents

- [Exercise Library](docs/features/exercise-library.md)
- [API Specification § 6.2](docs/05-api-specification.md#62-exercises)

## Definition of Done

- [ ] The three endpoints work, with feature tests for filtering, privacy and validation
- [ ] Backend CI is green

## After Completing This Task

1. Update [MASTER_IMPLEMENTATION_PLAN.md](MASTER_IMPLEMENTATION_PLAN.md) and [IMPLEMENTATION_PROGRESS.md](IMPLEMENTATION_PROGRESS.md).
2. Replace this file's task with Sprint 3, Task 4 (workout log tables).
3. Update the **Last updated** line below.

---

**Last updated:** 2026-12-08 · **Session:** Sprint 3 Task 2 (exercise seeder) · **Status:** implemented, awaiting review and merge.
