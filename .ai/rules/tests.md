---
paths:
  - 'tests/**'
---

# Tests

## it() vs test()
Use `it()` for behavior, named as a verb phrase ("it rejects a wrong password"), and `test()` for declarative facts (grants, labels, shapes). Keep one style per file.

## Controller vs action tests
Test each action in `tests/Feature/Actions/{Area}/{Name}ActionTest.php` by calling `app(XAction::class)->handle()` and asserting the real outcome. In controller tests, replace the action with `$this->mock()`, expect the `handle()` call with its arguments, and assert only transport: status, redirect, flash, validation errors, forbidden.
