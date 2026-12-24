## Task 4: add

1. **What server-side validation is needed?** Validate title, category, date, place, seats, email, and description before saving.
2. **Why preserve submitted values?** `$old` keeps the user's entries visible after validation errors.
3. **Why use Post-Redirect-Get?** Redirect after a successful save to prevent duplicate submissions on refresh.
4. **Why escape output?** Use `e()` with HTML output to prevent stored or submitted text from becoming executable HTML.
5. **How is the event stored?** Build a complete event array with `poster => null`, use `nextId()` and `saveEvents()`, then redirect to `events.php?msg=added`.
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
