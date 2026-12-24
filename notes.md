## Task 4: add

1. **What server-side validation is needed?** Validate title, category, date, place, seats, email, and description before saving.
2. **Why preserve submitted values?** `$old` keeps the user's entries visible after validation errors.
3. **Why use Post-Redirect-Get?** Redirect after a successful save to prevent duplicate submissions on refresh.
4. **Why escape output?** Use `e()` with HTML output to prevent stored or submitted text from becoming executable HTML.
5. **How is the event stored?** Build a complete event array with `poster => null`, use `nextId()` and `saveEvents()`, then redirect to `events.php?msg=added`.
