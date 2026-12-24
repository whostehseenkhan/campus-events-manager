<?php
declare(strict_types=1);
task4-add


 main
require __DIR__ . "/includes/functions.php";
require __DIR__ . "/includes/storage.php";

const CATEGORIES = ["Workshop", "Talk", "Competition", "Social"];

$events = loadEvents();
 task4-add
$today = date("Y-m-d");
$category = in_array($_GET["category"] ?? "", CATEGORIES, true)
    ? (string) $_GET["category"]
    : "";
$q = trim((string) ($_GET["q"] ?? ""));

$shown = array_filter($events, function (array $ev) use ($category, $q): bool {
    if ($category !== "" && $ev["category"] !== $category) {
        return false;
    }

$category = in_array($_GET["category"] ?? "", CATEGORIES, true) ? $_GET["category"] : "";
$when = in_array($_GET["when"] ?? "", ["upcoming", "past"], true) ? $_GET["when"] : "all";
$q = trim((string) ($_GET["q"] ?? ""));
$today = date("Y-m-d");

$shown = array_filter($events, function (array $ev) use ($category, $when, $q, $today): bool {
    if ($category !== "" && $ev["category"] !== $category) {
        return false;
    }
    if ($when === "upcoming" && $ev["date"] < $today) {
        return false;
    }
    if ($when === "past" && $ev["date"] >= $today) {
        return false;
    }
 main
    if ($q !== "" && stripos($ev["title"] . " " . $ev["place"], $q) === false) {
        return false;
    }
    return true;
});
 task4-add

$messages = [
    "added" => "The event was added.",
    
usort($shown, fn (array $a, array $b) => $a["date"] <=> $b["date"]);

$upcoming = array_filter($events, fn (array $ev) => $ev["date"] >= $today);
$totalSeats = array_sum(array_column($events, "seats"));
$perCategory = array_count_values(array_column($events, "category"));

$messages = [
    "added" => "The event was added.",
    "deleted" => "The event was deleted.",
    "notfound" => "That event does not exist.",
 main
];
$flash = $messages[$_GET["msg"] ?? ""] ?? null;

$pageTitle = "Events";
require __DIR__ . "/includes/header.php";
?>
<h2>Events</h2>

<?php if ($flash): ?>
  <div class="flash"><?= e($flash) ?></div>
<?php endif; ?>

task4-add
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

<div class="stats">
  <div class="stat"><strong><?= count($events) ?></strong>events</div>
  <div class="stat"><strong><?= count($upcoming) ?></strong>upcoming</div>
  <div class="stat"><strong><?= $totalSeats ?></strong>seats in total</div>
  <div class="stat"><strong><?= count($perCategory) ?></strong>categories</div>
</div>

<form class="card toolbar" method="get" action="events.php">
  <div>
    <label for="q">Search</label>
    <input id="q" name="q" value="<?= e($q) ?>" placeholder="title or place">
  </div>
  <div>
    <label for="category">Category</label>
    <select id="category" name="category">
      <option value="">All</option>
      <?php foreach (CATEGORIES as $c): ?>
        <option value="<?= e($c) ?>"<?= $c === $category ? " selected" : "" ?>><?= e($c) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label for="when">When</label>
    <select id="when" name="when">
      <option value="all"<?= $when === "all" ? " selected" : "" ?>>All dates</option>
      <option value="upcoming"<?= $when === "upcoming" ? " selected" : "" ?>>Upcoming</option>
      <option value="past"<?= $when === "past" ? " selected" : "" ?>>Past</option>
    </select>
  </div>
  <div><button type="submit">Filter</button></div>
</form>

<p><?= count($shown) ?> of <?= count($events) ?> events shown.
   <a href="events.php">Clear filters</a> · <a href="add.php">Add an event</a> · <a href="export.php">Download CSV</a></p>

<table>
  <tr><th>Poster</th><th>Title</th><th>Category</th><th>Date</th><th>Place</th><th>Seats</th><th></th></tr>
  <?php foreach ($shown as $ev): ?>
    <tr class="<?= $ev["date"] < $today ? "past" : "" ?>">
      <td>
        <?php if (!empty($ev["poster"])): ?>
          <img class="thumb" src="uploads/<?= e(basename((string) $ev["poster"])) ?>" alt="Poster of <?= e($ev["title"]) ?>">
        <?php endif; ?>
      </td>
      <td><strong><?= e($ev["title"]) ?></strong><br><small><?= e($ev["description"]) ?></small></td>
      <td><span class="tag"><?= e($ev["category"]) ?></span></td>
      <td><?= e(formatDate($ev["date"])) ?></td>
      <td><?= e($ev["place"]) ?></td>
      <td><?= (int) $ev["seats"] ?></td>
      <td>
        <form method="post" action="delete.php" onsubmit="return confirm('Delete this event?');">
          <input type="hidden" name="id" value="<?= (int) $ev["id"] ?>">
          <button type="submit" class="danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (count($shown) === 0): ?>
    <tr><td colspan="7">No events match your filters.</td></tr>
  <?php endif; ?>
</table>
<?php require __DIR__ . "/includes/footer.php"; ?>
 main
