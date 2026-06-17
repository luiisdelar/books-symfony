<?php

namespace App\Book\Infrastructure\Api;

use App\Book\Domain\Model\Book;
use App\Book\Domain\Port\BookProvider;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final class GutendexBookProvider implements BookProvider
{
    private const BASE_URL = 'https://gutendex.com';

    public function __construct(
        private HttpClientInterface $httpClient,
        private CacheInterface $cache
    ) {
    }

    public function search(string $query): array
    {
        return $this->cache->get(
            'books_search_' . md5($query),
            function (ItemInterface $item) use ($query): array {
                $item->expiresAfter(3600);

                $response = $this->httpClient->request('GET', self::BASE_URL . '/books', [
                    'query' => [
                        'search' => $query,
                    ],
                ]);

                $data = $response->toArray();

                return array_map(
                    fn (array $item): Book => $this->mapToBook($item),
                    $data['results'] ?? []
                );
            }
        );
    }

    public function findById(int $id): ?Book
    {
        return $this->cache->get(
            'book_' . $id,
            function (ItemInterface $item) use ($id): ?Book {
                $item->expiresAfter(3600);

                $response = $this->httpClient->request('GET', self::BASE_URL . '/books/' . $id);

                if ($response->getStatusCode() === 404) {
                    return null;
                }

                $data = $response->toArray();

                return $this->mapToBook($data);
            }
        );
    }

    private function mapToBook(array $data): Book
    {
        return new Book(
            $data['id'],
            $data['title'],
            $this->mapAuthors($data['authors'] ?? []),
            $data['subjects'] ?? []
        );
    }

    private function mapAuthors(array $authors): array
    {
        return array_map(
            fn (array $author): array => [
                'name' => $author['name'] ?? 'Unknown author',
                'birth_year' => $author['birth_year'] ?? null,
                'death_year' => $author['death_year'] ?? null,
            ],
            $authors
        );
    }
}
