<?php
// Name: Antwi Silas
// Student ID: 22450666
// Question 4

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
