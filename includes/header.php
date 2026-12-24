<?php
$pageTitle = $pageTitle ?? "Campus Events";
$current = basename($_SERVER["SCRIPT_NAME"]);
 task7-api

 task6-upload

 task1-arrays
 main
$nav = [
    "arrays.php" => "Arrays",
    "events.php" => "Events",
    "add.php" => "Add event",
    "live.html" => "Live (fetch)",
];
 task7-api


 main
 main
 main
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
 task7-api
  <title><?= htmlspecialchars((string) $pageTitle) ?> · Campus Events</title>
  <link rel="stylesheet" href="css/style.css">

 task6-upload
  <title><?= e($pageTitle) ?> · Campus Events</title>
  <link rel="stylesheet" href="includes/css/style.css">

 task1-arrays
  <title><?= htmlspecialchars($pageTitle) ?> · Campus Events</title>
  <link rel="stylesheet" href="css/style.css">

  <title><?= e($pageTitle) ?> · Campus Events</title>
  <link rel="stylesheet" href="includes/css/style.css">
 main
 main
 main
</head>
<body>
<header class="site-header">
  <h1>Campus Events Manager</h1>
  <nav>
 task7-api

 task6-upload

 task1-arrays
 main
    <?php foreach ($nav as $file => $label): ?>
      <a href="<?= $file ?>"<?= $file === $current ? ' class="active"' : '' ?>><?= htmlspecialchars($label) ?></a>
    <?php endforeach; ?>
  </nav>
</header>
<main class="page">
 task7-api


 main
    <a href="events.php"<?= $current === "events.php" ? ' class="active"' : "" ?>>Events</a>
    <a href="add.php"<?= $current === "add.php" ? ' class="active"' : "" ?>>Add event</a>
  </nav>
</header>
<main class="page">
 task6-upload

 main
 main
 main
