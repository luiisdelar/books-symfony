<?php

namespace App\Tests\Book\Application\GetBook;

use App\Book\Application\GetBook\GetBook;
use App\Book\Domain\Model\Book;
use App\Book\Domain\Port\BookProvider;
use PHPUnit\Framework\TestCase;

final class GetBookTest extends TestCase
{
    public function testItGetsBookById(): void
    {
        $book = new Book(
            1,
            'Don Quijote',
            [
                'name' => 'Cervantes Saavedra, Miguel de',
                'birth_year' => 1547,
                'death_year' => 1616,
            ],
            ['Fiction']
        );

        $bookProvider = $this->createMock(BookProvider::class);

        $bookProvider
            ->expects($this->once())
            ->method('findById')
            ->with(1)
            ->willReturn($book);

        $getBook = new GetBook($bookProvider);

        $result = $getBook(1);

        $this->assertSame($book, $result);
    }

    public function testItReturnsNullWhenBookDoesNotExist(): void
    {
        $bookProvider = $this->createMock(BookProvider::class);

        $bookProvider
            ->expects($this->once())
            ->method('findById')
            ->with(999)
            ->willReturn(null);

        $getBook = new GetBook($bookProvider);

        $result = $getBook(999);

        $this->assertNull($result);
    }

    public function testItThrowsExceptionWhenIdIsInvalid(): void
    {
        $bookProvider = $this->createMock(BookProvider::class);

        $bookProvider
            ->expects($this->never())
            ->method('findById');

        $getBook = new GetBook($bookProvider);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Book id must be greater than zero.');

        $getBook(0);
    }
}
