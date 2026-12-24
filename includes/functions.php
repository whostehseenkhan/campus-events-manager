<?php
declare(strict_types=1);

date_default_timezone_set("Asia/Karachi");

function e(?string $text): string
{
    return htmlspecialchars($text ?? "", ENT_QUOTES, "UTF-8");
}

function redirect(string $url): never
{
    header("Location: " . $url);
    exit;
}

function formatDate(string $iso): string
{
    $date = DateTimeImmutable::createFromFormat("!Y-m-d", $iso);
 task6-upload

 task1-arrays
    return $date && $date->format("Y-m-d") === $iso ? $date->format("d M Y") : $iso;
}

 main
    return $date && $date->format("Y-m-d") === $iso
        ? $date->format("d M Y")
        : $iso;
}
 task6-upload

 main
 main
