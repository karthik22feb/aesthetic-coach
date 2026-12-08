# Next Task

**This file always contains exactly one actionable development task — the next thing to do, right now.** Claude updates this file at the end of every development session per [AI_DEVELOPMENT_GUIDE.md § Definition of Done](docs/AI_DEVELOPMENT_GUIDE.md#definition-of-done-before-moving-to-the-next-task). Read this file first, before [MASTER_IMPLEMENTATION_PLAN.md](MASTER_IMPLEMENTATION_PLAN.md), when picking up work — it's the single-task version of that document's broader tracker.

**To actually start the session:** copy [CLAUDE_SESSION_TEMPLATE.md](CLAUDE_SESSION_TEMPLATE.md) and fill in its Session Information, Objective, and other sections using the task below.

---

## Task

**Sprint 1, Task 4 (backend half) — GitHub Actions CI for the Laravel backend.**

All Sprint 2 tasks (1–11) are done. `.github/workflows/` holds only `mobile-ci.yml`, so nothing runs the backend tests automatically, and they cannot run on the local Windows machine (`phpunit.xml` forces `DB_HOST=mysql`). Sprint 3 is largely backend work, so close this first.

## Context

- Task row: [TASK_BREAKDOWN.md § Sprint 1](docs/TASK_BREAKDOWN.md#sprint-1--infrastructure-authentication--project-setup), Task 4
- Still open elsewhere: staging (Sprint 1, Task 8), and the WAF's `PATCH` block, which is expected to stop onboarding at step 1 in production ([PRODUCTION_DEPLOYMENT_REPORT.md](PRODUCTION_DEPLOYMENT_REPORT.md))

## Primary Documents

- [CI/CD Pipeline § 3.1](docs/11-cicd-pipeline.md#31-backend-laravel)
- `.github/workflows/mobile-ci.yml`, `backend/phpunit.xml`

## Definition of Done

- [ ] Workflow runs on backend changes: `composer validate --strict`, Pint, Pest against a MySQL 8 service
- [ ] A run on GitHub is green

## After Completing This Task

1. Update [MASTER_IMPLEMENTATION_PLAN.md](MASTER_IMPLEMENTATION_PLAN.md) and [IMPLEMENTATION_PROGRESS.md](IMPLEMENTATION_PROGRESS.md).
2. Replace this file's task with Sprint 3, Task 1 (migrations: `exercises`, `workout_templates`, `template_exercises`).
3. Update the **Last updated** line below.

---

**Last updated:** 2026-12-08 · **Session:** Sprint 2 Task 11 (onboarding integration test) · **Status:** Tasks 10 (`0da5ef6`) and 11 implemented, validated (146/146 Flutter tests) and committed on `feature/onboarding-skip-resume-tests`, not yet merged to `main`.
