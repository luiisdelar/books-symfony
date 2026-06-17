<?php

namespace App\Book\Domain\Port;

use App\Book\Domain\Model\Book;

interface BookProvider
{
    /**
     * @return Book[]
     */
    public function search(string $query): array;

    public function findById(int $id): ?Book;
}
