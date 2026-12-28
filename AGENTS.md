---
description: Shared repository workflow rule applying EGM (Elephant-Goldfish Model) design, independent review, planning, migration safety, doc sync, and verification gates automatically on non-trivial tasks.
---

# Cible CRM — Agent Workflow Rules (EGM)

This file is shared by Antigravity and Codex. Apply these rules automatically without requiring `@[plugin:egm]` on every task.

## Scope

- **Apply automatically** to non-trivial tasks: new features, database schema or migration changes, request/lifecycle/workflow changes, authorization or department-isolation changes, cross-module refactors, and broad system audits.
- **Skip the heavy workflow** for trivial direct edits: copy/label tweaks, small CSS fixes, quick Q&A, single-line bug fixes, and `Review & Commit` (still run relevant tests and `git diff --check`).

## Mandatory Steps for Non-Trivial Tasks

1. **Design & Decisions First**
   - Inspect existing code, tests, migrations, and docs before proposing changes.
   - Capture the design (goals, non-goals, architecture, risks, alternatives, file plan, verification plan) in `docs/designs/<feature>.md`.
   - Record new architectural decisions in `docs/DECISIONS.md`; when changing an approved decision, add a new decision that explicitly supersedes the old one and keep the old decision as historical.

2. **Independent Goldfish Review Before Coding**
   - When fresh-context subagents are available, run independent reviewers (`egm-zoom-out`, `egm-comprehension`, `egm-design`, `egm-implementation-readiness`, `egm-codebase-details`) with explicit file paths (`GoldfishContext`).
   - Save review outputs under `docs/egm/<feature>/`.
   - Resolve every `Blocker` and `Major` finding in the design and plan before editing production code.
   - Never run a same-context review and label it a Goldfish review; if subagents fail (quota, permission, or runtime limits), state the limitation clearly before proceeding.

3. **Implementation Plan & Task Tracking**
   - Maintain a concrete step-by-step plan and checklist in `tasks/plan.md` and `tasks/todo.md` (with explicit rollout/deployment gates).
   - Mark checklist items `[x]` only after verifying the supporting evidence.

4. **Migration Safety Preflight**
   - Check `php artisan migrate:status` and inspect existing row values before changing any migration.
   - Never rewrite a migration that has already run in any persistent environment; add a forward migration instead.
   - Stop automatic data conversion if ambiguous or combined rows lack an approved row-specific mapping.

5. **Test-First Implementation & Doc Sync**
   - Cover core invariants, database defaults below the service layer, department/permission boundaries, notification/reminder isolation, UI behavior, and export isolation (including ensuring resale exports never leak rental-only fields).
   - Update `docs/PRD.md`, `docs/DATA_MODEL.md`, `docs/WORKFLOWS.md`, `docs/ACCEPTANCE_TESTS.md`, and `GLOSSARY.md` alongside the code to prevent drift.
   - Keep `docs/ACCEPTANCE_TESTS.md` statuses honest (`Pass` only after the listed test passes).

6. **Verification Gate Before Claiming Completion**
   - Run focused tests, the full `php artisan test` suite, `php -l` on changed PHP files, and `git diff --check`.
   - Report exact observed counts and any remaining pre-deployment checks (e.g., staging/production migration preflight).
