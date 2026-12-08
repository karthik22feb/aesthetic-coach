# Next Task

**This file always contains exactly one actionable development task — the next thing to do, right now.** Claude updates this file at the end of every development session per [AI_DEVELOPMENT_GUIDE.md § Definition of Done](docs/AI_DEVELOPMENT_GUIDE.md#definition-of-done-before-moving-to-the-next-task). Read this file first, before [MASTER_IMPLEMENTATION_PLAN.md](MASTER_IMPLEMENTATION_PLAN.md), when picking up work — it's the single-task version of that document's broader tracker.

**To actually start the session:** copy [CLAUDE_SESSION_TEMPLATE.md](CLAUDE_SESSION_TEMPLATE.md) and fill in its Session Information, Objective, and other sections using the task below.

---

## Task

**Sprint 2, Task 11 — Integration test: full onboarding flow reaches Home with AI step correctly deferred.**

Sprint 2 Tasks 1–10 are done. Task 11 is the last open Sprint 2 row in [TASK_BREAKDOWN.md § Sprint 2](docs/TASK_BREAKDOWN.md#sprint-2--user-profile--ai-onboarding) and depends on Tasks 6 and 10.

`onboarding_flow_screen_test.dart` already drives all 5 steps to Home with fake repositories. Decide first what this task adds beyond that: a device-level test (`integration_test` package, not yet a dependency, needs an emulator and a backend) or a repository-and-HTTP-level test under `mobile/test/integration/` (currently empty).

## Context

- Sprint: [Phase 1 · Sprint 2 — User Profile & AI Onboarding](docs/16-development-roadmap.md#phase-1--sprint-2--user-profile--ai-onboarding)
- **Production limitation:** onboarding step 1 sends `PATCH /me` and cannot be skipped, and the institutional WAF blocks `PATCH` ([PRODUCTION_DEPLOYMENT_REPORT.md](PRODUCTION_DEPLOYMENT_REPORT.md)). A run against the production URL is expected to stop at step 1 (inferred from code, not runtime-tested).
- Goal creation is still mock-backed in the app, so no `goals` row reaches the server.

## Primary Documents

- [Onboarding § Acceptance Criteria](docs/features/onboarding.md#acceptance-criteria) — the AI-conversation parts cannot be met until Sprint 5
- `mobile/test/widget/onboarding_flow_screen_test.dart`

## Definition of Done (for Task 11, once started)

- [ ] Test level (device vs. HTTP-level) decided and recorded
- [ ] Full flow reaches Home with the AI step deferred
- [ ] `flutter analyze`, `flutter test`, `dart format --set-exit-if-changed` all clean

## After Completing This Task

1. Confirm the Definition of Done above is fully met — see [AI_DEVELOPMENT_GUIDE.md § Definition of Done](docs/AI_DEVELOPMENT_GUIDE.md#definition-of-done-before-moving-to-the-next-task).
2. Update [MASTER_IMPLEMENTATION_PLAN.md](MASTER_IMPLEMENTATION_PLAN.md) and [IMPLEMENTATION_PROGRESS.md](IMPLEMENTATION_PROGRESS.md).
3. Replace this file's task with the next one.
4. Update the **Last updated** line below.

---

**Last updated:** 2026-12-08 · **Session:** Sprint 2 Task 10 (onboarding skip/resume widget tests) · **Status:** Task 10 implemented, validated (144/144 Flutter tests) and committed on `feature/onboarding-skip-resume-tests`. Tasks 7+8 are committed (`268ca4c`).
