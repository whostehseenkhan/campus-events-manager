## Task 4: add

1. **What server-side validation is needed?** Validate title, category, date, place, seats, email, and description before saving.
2. **Why preserve submitted values?** `$old` keeps the user's entries visible after validation errors.
3. **Why use Post-Redirect-Get?** Redirect after a successful save to prevent duplicate submissions on refresh.
4. **Why escape output?** Use `e()` with HTML output to prevent stored or submitted text from becoming executable HTML.
5. **How is the event stored?** Build a complete event array with `poster => null`, use `nextId()` and `saveEvents()`, then redirect to `events.php?msg=added`.
 task7-api

## Task 7: attack table

| Attack / test | Expected result / placeholder |
|---|---|
| `<img src=x onerror=alert(1)>` | Treated as text and escaped; no alert should execute. |
| `events.php?q=<script>alert(1)</script>` | Search input/output remains inert; no script should execute. |
| Direct `delete.php` | Refused unless it is a valid POST delete request. |
| POST `delete.php` with `id=abc` | No event is deleted; invalid ID is not found. |
| 2 MB image | Upload is rejected by the 1 MB size limit. |
| Text renamed to `.png` | Real-MIME and image validation reject the file. |
| `data/events.json` & `uploads/` | Direct storage content and upload directory access are blocked or not exposed. |
| `api/events.php?id=1%20OR%201=1` | ID parsing fails or the event is not found; no event is returned. |

**Improvements:** add CSRF tokens to state-changing requests, require login/authorization for add/delete/export operations, and replace the JSON file with a database for safer transactions and access control.

 task6-upload

## Task 6: upload

| Test file | Expected result |
|---|---|
| Normal PNG | Accepted and stored with a random `.png` filename. |
| File over 1 MB | Rejected with a poster size error. |
| fake.jpg (really text) | Rejected because the real MIME type and image check fail. |
| shell.png (really PHP) | Rejected because the real MIME type is not an allowed image type. |

1. **What should be checked for a poster upload?** Check the upload error, size limit, real MIME type, image format, and image dimensions.
2. **Why use a random filename?** It prevents collisions and avoids using an attacker-controlled original name.
3. **Why restrict the uploads directory?** Directory restrictions reduce exposure and block scripts from running.
4. **Why validate the real file content?** Browser MIME values and extensions can be forged, so `finfo` and `getimagesize()` verify the actual image.

 main
 main
