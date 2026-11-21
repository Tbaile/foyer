---
paths:
  - 'app/Policies/**'
  - 'app/Http/Requests/**'
  - 'app/Http/Controllers/**'
  - 'app/Enums/**'
---

# Authorization

## Which layer decides what
- **Can this role use the feature at all?** A `Permission` case, granted in `Role::permissions()`, checked by route middleware (`can:users.manage`).
- **Can this user act on this record?** A policy method in `app/Policies`, built on the role rules in the `Role` enum (e.g. `Role::canManage()`).
- **Which values may this user send?** The Form Request's `rules()`, e.g. `Rule::enum(Role::class)->only($this->user()->role->assignableRoles())`.

## Enforce in the Form Request, not the controller
Call the policy from the Form Request's `authorize()`. It runs before `rules()`, so a forbidden request gets a 403 without learning anything from validation errors (such as "email already in use"). Laravel resolves and validates a Form Request before the controller body runs, so a `Gate::authorize()` in the controller would come too late. Don't put authorization in actions; they stay free of the request.

## The frontend reads, never decides
Send the policy's answers to the page (e.g. a `can: {update, delete}` flag on each row, or `assignableRoles`) and drive the UI from them. Don't repeat permission logic in Vue.

## Tests
Test the full role × target matrix against the policy in `tests/Feature/Policies`. In controller tests, assert one refused case per endpoint (403) and one disallowed value (validation error).
