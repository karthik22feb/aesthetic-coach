# Next Task

**This file always contains exactly one actionable development task — the next thing to do, right now.** Claude updates this file at the end of every development session per [AI_DEVELOPMENT_GUIDE.md § Definition of Done](docs/AI_DEVELOPMENT_GUIDE.md#definition-of-done-before-moving-to-the-next-task). Read this file first, before [MASTER_IMPLEMENTATION_PLAN.md](MASTER_IMPLEMENTATION_PLAN.md), when picking up work — it's the single-task version of that document's broader tracker.

**To actually start the session:** copy [CLAUDE_SESSION_TEMPLATE.md](CLAUDE_SESSION_TEMPLATE.md) and fill in its Session Information, Objective, and other sections using the task below.

---

## Task

**Sprint 3, Task 1 — Migrations: `exercises`, `workout_templates`, `template_exercises`.**

All Sprint 2 tasks (1–11) are done and backend CI exists, so migration work can now be tested automatically.

## Context

- Task row: [TASK_BREAKDOWN.md § Sprint 3](docs/TASK_BREAKDOWN.md#sprint-3--workout-engine--exercise-library), Task 1
- Backend tests run in GitHub Actions; they do not run on the local Windows machine (`phpunit.xml` forces `DB_HOST=mysql`, and local dev dependencies are not installed)
- Open items outside this task:
  - The institutional WAF blocks `PATCH`, expected to stop onboarding at step 1 in production
  - The WAF also replaces the app's `422` validation responses with its own `404` page, so users see no field errors
  - Staging (Sprint 1, Task 8) is not provisioned
  - Mobile CI is pinned to Flutter 3.47.2 until the app moves to `package:material_ui`

## Primary Documents

- [Database Design § 3.2](docs/04-database-design.md#32-exercise-library--workouts)

## Definition of Done

- [ ] Three migrations (and models) match the database design
- [ ] Backend CI is green

## After Completing This Task

1. Update [MASTER_IMPLEMENTATION_PLAN.md](MASTER_IMPLEMENTATION_PLAN.md) and [IMPLEMENTATION_PROGRESS.md](IMPLEMENTATION_PROGRESS.md).
2. Replace this file's task with Sprint 3, Task 2 (exercise seeder).
3. Update the **Last updated** line below.

---

**Last updated:** 2026-12-08 · **Session:** backend CI, security upgrade, Sprint 2 Tasks 10–11 · **Status:** all merged to `main` (#9–#12, latest `5682c05`).
