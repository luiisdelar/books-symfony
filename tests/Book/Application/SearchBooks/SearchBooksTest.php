<?php

namespace App\Tests\Book\Application\SearchBooks;

use App\Book\Application\SearchBooks\SearchBooks;
use App\Book\Domain\Model\Book;
use App\Book\Domain\Port\BookProvider;
use PHPUnit\Framework\TestCase;

final class SearchBooksTest extends TestCase
{
    public function testItSearchesBooksByQuery(): void
    {
        $book = new Book(
            1,
            'Don Quijote',
            ['Miguel de Cervantes'],
            ['Fiction']
        );

        $bookProvider = $this->createMock(BookProvider::class);

        $bookProvider
            ->expects($this->once())
            ->method('search')
            ->with('quijote')
            ->willReturn([$book]);

        $searchBooks = new SearchBooks($bookProvider);

        $result = $searchBooks('quijote');

        $this->assertSame([$book], $result);
    }

    public function testItTrimsSearchQuery(): void
    {
        $bookProvider = $this->createMock(BookProvider::class);

        $bookProvider
            ->expects($this->once())
            ->method('search')
            ->with('quijote')
            ->willReturn([]);

        $searchBooks = new SearchBooks($bookProvider);

        $searchBooks('  quijote  ');
    }

    public function testItThrowsExceptionWhenQueryIsEmpty(): void
    {
        $bookProvider = $this->createMock(BookProvider::class);

        $bookProvider
            ->expects($this->never())
            ->method('search');

        $searchBooks = new SearchBooks($bookProvider);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Search query cannot be empty.');

        $searchBooks('   ');
    }
}
