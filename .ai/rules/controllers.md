---
paths:
  - 'app/Http/Controllers/**'
---

# Controllers

## Controllers are transport only
Controllers only validate (Form Request), call an action injected into the method, and respond (render, flash, redirect). Don't put business logic here; move it into an `app/Actions` class.
Unpack the validated data into the action's typed arguments (e.g. `Role::from($request->validated('role'))`); don't pass `validated()` arrays. Turn the action's exceptions into HTTP responses here (e.g. a `ValidationException` for the form).
Simple reads can query the model directly; give a complex or reused query a scope on the model.
