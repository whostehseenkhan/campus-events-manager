<?php
declare(strict_types=1);

require __DIR__ . "/includes/functions.php";
require __DIR__ . "/includes/storage.php";

const CATEGORIES = ["Workshop", "Talk", "Competition", "Social"];

$events = loadEvents();
$today = date("Y-m-d");
$category = in_array($_GET["category"] ?? "", CATEGORIES, true)
    ? (string) $_GET["category"]
    : "";
$q = trim((string) ($_GET["q"] ?? ""));

$shown = array_filter($events, function (array $ev) use ($category, $q): bool {
    if ($category !== "" && $ev["category"] !== $category) {
        return false;
    }
    if ($q !== "" && stripos($ev["title"] . " " . $ev["place"], $q) === false) {
        return false;
    }
    return true;
});

$messages = [
    "added" => "The event was added.",
];
$flash = $messages[$_GET["msg"] ?? ""] ?? null;

$pageTitle = "Events";
require __DIR__ . "/includes/header.php";
?>
<h2>Events</h2>

<?php if ($flash): ?>
  <div class="flash"><?= e($flash) ?></div>
<?php endif; ?>

<form class="card" method="get" action="events.php">
  <label for="q">Search</label>
  <input id="q" name="q" value="<?= e($q) ?>">

  <label for="category">Category</label>
  <select id="category" name="category">
    <option value="">All</option>
    <?php foreach (CATEGORIES as $c): ?>
      <option value="<?= e($c) ?>"<?= $c === $category ? " selected" : "" ?>><?= e($c) ?></option>
    <?php endforeach; ?>
  </select>

  <button type="submit">Filter</button>
</form>

<p><a class="btn" href="add.php">Add an event</a></p>

<?php foreach ($shown as $ev): ?>
  <article class="card">
    <h3><?= e((string) $ev["title"]) ?></h3>
    <p><?= e((string) $ev["category"]) ?> · <?= e((string) $ev["date"]) ?> · <?= e((string) $ev["place"]) ?></p>
  </article>
<?php endforeach; ?>

<?php if (count($shown) === 0): ?>
  <p>No events match your filters.</p>
<?php endif; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>
