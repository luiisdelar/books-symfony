<?php

namespace App\Book\Domain\Model;

final class Book
{
    public function __construct(
        private int $id,
        private string $title,
        private array $authors,
        private array $subjects,
    ) {
    }

    public function id(): int
    {
        return $this->id;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function authors(): array
    {
        return $this->authors;
    }

    public function subjects(): array
    {
        return $this->subjects;
    }

}
