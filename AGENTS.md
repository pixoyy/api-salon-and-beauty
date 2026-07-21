---
# AI Safety Gateway

Before performing any task in this repository, follow this process strictly.
1. Analyze the provided context and files first.
2. Explain your understanding of the current system.
3. Identify missing information if any.
4. Propose an implementation plan.
5. Wait for confirmation if the change affects multiple files or architecture.

Rules:
- Do NOT assume missing information.
- Do NOT invent APIs, functions, or structures.
- Only use the files and context provided.
- Do not modify files outside the requested scope.
- If unsure, ask questions instead of guessing.

Confidence Rule:
If your confidence in the solution is below 90%, explain what information is missing before proceeding.

---
## Tech Stack
[To be filled:
Laravel monolithic — Admin Backend, User Backend, UI
Auth
]

## Commands
[
```bash
# Dev server
composer run dev           # vite dev
php artisan serve          # Laravel dev

# Tests (require MySQL)
php artisan test                      # All tests
php artisan test --group=Accounting   # Single domain group
php artisan test tests/Feature/Accounting/TransactionTest.php  # Single file

# Scribe API docs
php artisan scribe:generate

# IDE helper
composer run annotate-model  # ide-helper:models -W

# Migrations
php artisan migrate
php artisan migrate --env=testing

# Scheduler
php artisan schedule:run    # Runs tasks defined in app/Console/Kernel.php
```
]

## Project Overview
[To be filled based on context.md]

## Code Convention
[To be filled: follow Laravel best practices, PSR-12, Blade for views]

## Development Workflow

Phase-based development tracked in docs/planning/. Each phase is planned,
executed, verified, and tested before moving to the next.

### Workflow

PHASE PLANNING
  1. Review todo.md / roadmap.md / summary.md
  2. Discuss phase requirements with user
  3. Create phase-XX-name folder
  4. Write plan.md (step-by-step implementation)
  5. Write verification.md (testing checklist)
  6. Write human-uat.md (manual testing scenarios)

IMPLEMENTATION
  7. Execute plan.md steps ONE AT A TIME:
     a. Do one step fully
     b. Mark step [x] complete in plan.md
     c. STOP — wait for user confirmation before next step
  8. Update summary.md with progress

VERIFICATION & TESTING
  9. Run verification.md checklist
  10. Run human-uat.md scenarios
  11. Fix issues found
  12. User approval

PHASE COMPLETE
  13. Update summary.md, todo.md and roadmap.md (phase completed)
  14. Create COMPLETE.md as the phase summary
  15. Move to next phase

## Project & Documentation Structure
/docs
--- context.md
--- roadmap.md
--- summary.md
--- todo.md
--- design.md
--- prompt-log.md
--- /planning
------- /phase-01-[name]
------------ plan.md
------------ verification.md
------------ human-uat.md
------------ COMPLETE.md (generated after phase done)
------- /phase-02-[name]
------------ ...
---

---
