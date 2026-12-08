# Next Task

**This file always contains exactly one actionable development task — the next thing to do, right now.** Claude updates this file at the end of every development session per [AI_DEVELOPMENT_GUIDE.md § Definition of Done](docs/AI_DEVELOPMENT_GUIDE.md#definition-of-done-before-moving-to-the-next-task). Read this file first, before [MASTER_IMPLEMENTATION_PLAN.md](MASTER_IMPLEMENTATION_PLAN.md), when picking up work — it's the single-task version of that document's broader tracker.

**To actually start the session:** copy [CLAUDE_SESSION_TEMPLATE.md](CLAUDE_SESSION_TEMPLATE.md) and fill in its Session Information, Objective, and other sections using the task below.

---

## Task

**Sprint 3, Task 2 — Exercise seeder (~150 curated exercises, idempotent `updateOrCreate` on `slug`).**

Task 1 (tables and models) is done (#15).

## Context

- Task row: [TASK_BREAKDOWN.md § Sprint 3](docs/TASK_BREAKDOWN.md#sprint-3--workout-engine--exercise-library), Task 2
- **Decide first:** the fixed taxonomies for `primary_muscle_group` and `equipment` ([Exercise Library § Validation Rules](docs/features/exercise-library.md#validation-rules)) are not listed anywhere; the seeder and Task 3's validation must share them
- The exercise content needs review by someone who knows training before it reaches users
- Backend tests run in GitHub Actions, not on the local Windows machine
- Open items outside this task:
  - Production has not run the #15 migrations
  - The institutional WAF blocks `PATCH`/`PUT` and replaces `422` responses with a `404` page
  - Staging (Sprint 1, Task 8) is not provisioned
  - Mobile CI is pinned to Flutter 3.47.2 until the app moves to `package:material_ui`

## Primary Documents

- [Database Seeding](docs/database-seeding.md)
- [Exercise Library](docs/features/exercise-library.md)

## Definition of Done

- [ ] Taxonomies agreed and recorded
- [ ] Seeder is idempotent (running twice creates no duplicates), with a test
- [ ] Backend CI is green

## After Completing This Task

1. Update [MASTER_IMPLEMENTATION_PLAN.md](MASTER_IMPLEMENTATION_PLAN.md) and [IMPLEMENTATION_PROGRESS.md](IMPLEMENTATION_PROGRESS.md).
2. Replace this file's task with Sprint 3, Task 3 (exercise endpoints).
3. Update the **Last updated** line below.

---

**Last updated:** 2026-12-08 · **Session:** Sprint 3 Task 1 (exercise and template schema) · **Status:** implemented, backend CI green (178 tests), pull request #15.
