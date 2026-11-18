---
paths:
  - 'app/Actions/**'
---

# Actions

## Action classes
Put business logic in `app/Actions/{Area}/{Name}Action.php` as a plain class with a single `handle()` method; it never touches the request, session, Inertia or redirects, so any caller (controller, CLI, job) can use it. Use facades; add a constructor only when a dependency can't be reached through one.
Take typed arguments, not arrays of attributes. Report failures with exceptions from `app/Exceptions`, not HTTP ones like `ValidationException`.
