<?php

namespace App\Book\Application\SearchBooks;

use App\Book\Domain\Port\BookProvider;

final class SearchBooks
{
    public function __construct(
        private BookProvider $bookProvider
    ) {
    }

    public function __invoke(string $query): array
    {
        $query = trim($query);

        if ($query === '') {
            throw new \InvalidArgumentException('Search query cannot be empty.');
        }

        return $this->bookProvider->search($query);
    }
}
