<?php
declare(strict_types=1);

require __DIR__ . "/includes/functions.php";
require __DIR__ . "/includes/storage.php";

const CATEGORIES = ["Workshop", "Talk", "Competition", "Social"];
const UPLOAD_DIR = __DIR__ . "/uploads/";

$old = [
    "title" => "",
    "category" => "",
    "date" => "",
    "place" => "",
    "seats" => "",
    "email" => "",
    "description" => "",
];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $field => $_value) {
        $old[$field] = isset($_POST[$field]) ? (string) $_POST[$field] : "";
    }

    $title = trim($old["title"]);
    if (mb_strlen($title) < 3 || mb_strlen($title) > 80) {
        $errors[] = "Title must be between 3 and 80 characters.";
    }

    if (!in_array($old["category"], CATEGORIES, true)) {
        $errors[] = "Choose a valid category.";
    }

    $dateText = trim($old["date"]);
    $date = DateTimeImmutable::createFromFormat("!Y-m-d", $dateText);
    $validDate = $date !== false
        && $date->format("Y-m-d") === $dateText
        && !DateTimeImmutable::getLastErrors();
    if (!$validDate) {
        $errors[] = "Enter a valid date in Y-m-d format.";
    } elseif ($dateText < date("Y-m-d")) {
        $errors[] = "Date must be today or in the future.";
    }

    $place = trim($old["place"]);
    if ($place === "") {
        $errors[] = "Place is required.";
    } elseif (mb_strlen($place) > 60) {
        $errors[] = "Place must be 60 characters or fewer.";
    }

    $seats = filter_var($old["seats"], FILTER_VALIDATE_INT);
    if ($seats === false || $seats < 1 || $seats > 500) {
        $errors[] = "Seats must be a whole number between 1 and 500.";
    }

    $email = trim($old["email"]);
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = "Enter a valid email address.";
    }

    $description = trim($old["description"]);
    if (mb_strlen($description) > 300) {
        $errors[] = "Description must be 300 characters or fewer.";
    }

 task6-upload
    $poster = null;
    $file = $_FILES["poster"] ?? null;

    if ($file !== null && $file["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($file["error"] !== UPLOAD_ERR_OK) {
            $errors[] = "Poster upload failed.";
        } elseif ($file["size"] > 1_000_000) {
            $errors[] = "Poster must be 1 MB or smaller.";
        } else {
            $allowed = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp",
            ];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);

            if (!isset($allowed[$mime])) {
                $errors[] = "Poster must be a JPEG, PNG, or WebP image.";
            } elseif (getimagesize($file["tmp_name"]) === false) {
                $errors[] = "Poster must be a valid image.";
            }
        }
    }

    if (count($errors) === 0 && $file !== null && $file["error"] !== UPLOAD_ERR_NO_FILE) {
        $allowed = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp",
        ];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);
        $poster = bin2hex(random_bytes(8)) . "." . $allowed[$mime];

        if (!move_uploaded_file($file["tmp_name"], UPLOAD_DIR . $poster)) {
            $errors[] = "Could not save the poster.";
        }
    }


 main
    if ($errors === []) {
        $events = loadEvents();
        $events[] = [
            "id" => nextId($events),
            "title" => $title,
            "category" => $old["category"],
            "date" => $dateText,
            "place" => $place,
            "seats" => $seats,
            "email" => $email,
            "description" => $description,
 task6-upload
            "poster" => $poster,

            "poster" => null,
 main
        ];

        if (!saveEvents($events)) {
            $errors[] = "Could not save the event.";
        } else {
            redirect("events.php?msg=added");
        }
    }
}

$pageTitle = "Add event";
require __DIR__ . "/includes/header.php";
?>
<h2>Add an event</h2>

<?php if ($errors): ?>
  <div class="errors">
    <strong>Please fix the following:</strong>
    <ul>
      <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form class="card" method="post" action="add.php" enctype="multipart/form-data" novalidate>
  <label for="title">Title</label>
  <input id="title" name="title" value="<?= e($old["title"]) ?>" maxlength="80">

  <label for="category">Category</label>
  <select id="category" name="category">
    <option value="">Choose a category</option>
    <?php foreach (CATEGORIES as $category): ?>
      <option value="<?= e($category) ?>"<?= $old["category"] === $category ? " selected" : "" ?>>
        <?= e($category) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="date">Date</label>
  <input id="date" name="date" type="text" value="<?= e($old["date"]) ?>" placeholder="Y-m-d">

  <label for="place">Place</label>
  <input id="place" name="place" value="<?= e($old["place"]) ?>" maxlength="60">

  <label for="seats">Seats</label>
  <input id="seats" name="seats" type="number" min="1" max="500" value="<?= e($old["seats"]) ?>">

  <label for="email">Email</label>
  <input id="email" name="email" type="email" value="<?= e($old["email"]) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="5" maxlength="300"><?= e($old["description"]) ?></textarea>

 task6-upload
  <label for="poster">Poster</label>
  <input id="poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp">

  <!-- UPLOAD-FIELD -->


  <button type="submit">Add event</button>
  <a class="btn secondary" href="events.php">Cancel</a>
</form>

<?php require __DIR__ . "/includes/footer.php"; ?>
