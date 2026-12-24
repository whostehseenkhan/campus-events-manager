<?php
declare(strict_types=1);

require __DIR__ . "/../includes/storage.php";

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");

function sendJson(mixed $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");
    sendJson(["error" => "Method not allowed"], 405);
}

$events = loadEvents();

if (array_key_exists("id", $_GET)) {
    $id = filter_var($_GET["id"], FILTER_VALIDATE_INT);
    $event = $id === false ? null : findEvent($events, $id);

    if ($event === null) {
        sendJson(["error" => "Event not found"], 404);
    }

    sendJson($event);
}

$category = trim((string) ($_GET["category"] ?? ""));
$when = trim((string) ($_GET["when"] ?? ""));
$today = date("Y-m-d");

$filtered = array_filter($events, function (array $event) use ($category, $when, $today): bool {
    if ($category !== "" && ($event["category"] ?? "") !== $category) {
        return false;
    }
    if ($when === "upcoming" && ($event["date"] ?? "") < $today) {
        return false;
    }
    return true;
});

usort($filtered, fn(array $a, array $b): int => ($a["date"] ?? "") <=> ($b["date"] ?? ""));
$filtered = array_values($filtered);

sendJson([
    "count" => count($filtered),
    "events" => $filtered,
]);
