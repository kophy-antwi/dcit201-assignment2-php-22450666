<?php
// Name: Antwi Silas
// Student ID: 22450666
// Question 1

declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/D', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        // Apply the same trimming and empty check to the initial name
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }
}
