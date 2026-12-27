<?php
// Name: Antwi Silas
// Student ID: 22450666
// Question 4

declare(strict_types=1);

require_once 'Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $path = "$folder/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}