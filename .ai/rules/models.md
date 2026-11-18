---
paths:
  - 'app/Models/**'
---

# Models

## Models hold no logic
Models hold only casts, attributes, relations and scopes; put any behavior in an `app/Actions` class. Add a scope for a query that is complex or used in more than one place.
