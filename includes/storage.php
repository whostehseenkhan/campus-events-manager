<?php
declare(strict_types=1);

const DATA_FILE = __DIR__ . "/../data/events.json";

function loadEvents(): array
{
    if (!is_file(DATA_FILE)) {
        return [];
    }
 task7-api


 task6-upload


 task1-arrays


 main
 main
 main
    $json = file_get_contents(DATA_FILE);
    if ($json === false || trim($json) === "") {
        return [];
    }
 task7-api


 task6-upload


 task1-arrays


 main
 main
 main
    try {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return [];
    }
 task7-api


 task6-upload


 task1-arrays


 main
 main
 main
    return is_array($data) ? $data : [];
}

function saveEvents(array $events): bool
{
 task7-api

 task6-upload

 task1-arrays
    $json = json_encode(array_values($events), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }

 main
 main
    $json = json_encode(
        array_values($events),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    if ($json === false) {
        return false;
    }

 task7-api

 task6-upload

 main
 main
 main
    return file_put_contents(DATA_FILE, $json . "\n", LOCK_EX) !== false;
}

function nextId(array $events): int
{
    return $events === [] ? 1 : max(array_column($events, "id")) + 1;
}
 task7-api

 task6-upload

 task1-arrays
 main

function findEvent(array $events, int $id): ?array
{
    foreach ($events as $event) {
        if ((int) ($event["id"] ?? 0) === $id) {
            return $event;
        }
    }
    return null;
}
 task7-api


 main
 main
 main
