<?php
$pageTitle = $pageTitle ?? "Campus Events";
$current = basename($_SERVER["SCRIPT_NAME"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> · Campus Events</title>
  <link rel="stylesheet" href="includes/css/style.css">
</head>
<body>
<header class="site-header">
  <h1>Campus Events Manager</h1>
  <nav>
    <a href="events.php"<?= $current === "events.php" ? ' class="active"' : "" ?>>Events</a>
    <a href="add.php"<?= $current === "add.php" ? ' class="active"' : "" ?>>Add event</a>
  </nav>
</header>
<main class="page">
