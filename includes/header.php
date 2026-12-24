<?php
$pageTitle = $pageTitle ?? "Campus Events";
$current = basename($_SERVER["SCRIPT_NAME"]);
 task1-arrays
$nav = [
    "arrays.php" => "Arrays",
    "events.php" => "Events",
    "add.php"    => "Add event",
    "live.html"  => "Live (fetch)",
];

 main
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
 task1-arrays
  <title><?= htmlspecialchars($pageTitle) ?> · Campus Events</title>
  <link rel="stylesheet" href="css/style.css">

  <title><?= e($pageTitle) ?> · Campus Events</title>
  <link rel="stylesheet" href="includes/css/style.css">
 main
</head>
<body>
<header class="site-header">
  <h1>Campus Events Manager</h1>
  <nav>
 task1-arrays
    <?php foreach ($nav as $file => $label): ?>
      <a href="<?= $file ?>"<?= $file === $current ? ' class="active"' : '' ?>><?= htmlspecialchars($label) ?></a>
    <?php endforeach; ?>
  </nav>
</header>
<main class="page">

    <a href="events.php"<?= $current === "events.php" ? ' class="active"' : "" ?>>Events</a>
    <a href="add.php"<?= $current === "add.php" ? ' class="active"' : "" ?>>Add event</a>
  </nav>
</header>
<main class="page">
 main
