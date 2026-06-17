<?php

namespace App\Book\Application\GetBook;

use App\Book\Domain\Model\Book;
use App\Book\Domain\Port\BookProvider;

final class GetBook
{
    public function __construct(
        private BookProvider $bookProvider
    ) {
    }

    public function __invoke(int $id): ?Book
    {
        if ($id <= 0) {
            throw new \InvalidArgumentException('Book id must be greater than zero.');
        }

        return $this->bookProvider->findById($id);
    }
}
