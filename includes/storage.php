<?php
declare(strict_types=1);

const DATA_FILE = __DIR__ . "/../data/events.json";

function loadEvents(): array
{
    if (!is_file(DATA_FILE)) {
        return [];
    }
 task1-arrays


 main
    $json = file_get_contents(DATA_FILE);
    if ($json === false || trim($json) === "") {
        return [];
    }
 task1-arrays


 main
    try {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return [];
    }
 task1-arrays


 main
    return is_array($data) ? $data : [];
}

function saveEvents(array $events): bool
{
 task1-arrays
    $json = json_encode(array_values($events), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }

    $json = json_encode(
        array_values($events),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    if ($json === false) {
        return false;
    }

 main
    return file_put_contents(DATA_FILE, $json . "\n", LOCK_EX) !== false;
}

function nextId(array $events): int
{
    return $events === [] ? 1 : max(array_column($events, "id")) + 1;
}
 task1-arrays

function findEvent(array $events, int $id): ?array
{
    foreach ($events as $event) {
        if ($event["id"] === $id) {
            return $event;
        }
    }
    return null;
}

 main
