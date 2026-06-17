<?php

namespace App\Book\Infrastructure\Http\Controller;

use App\Book\Application\SearchBooks\SearchBooks;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class SearchBooksController
{
    #[OA\Get(
        path: '/api/books',
        summary: 'Buscar libros',
        description: 'Busca libros en Gutendex mediante una cadena de texto.',
        tags: ['Books'],
        parameters: [
            new OA\Parameter(
                name: 'query',
                description: 'Texto usado para buscar libros.',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'quijote')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de libros encontrados.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 2000),
                                    new OA\Property(property: 'title', type: 'string', example: 'Don Quijote'),
                                    new OA\Property(
                                        property: 'authors',
                                        type: 'array',
                                        items: new OA\Items(
                                            properties: [
                                                new OA\Property(property: 'name', type: 'string', example: 'Cervantes Saavedra, Miguel de'),
                                                new OA\Property(property: 'birth_year', type: 'integer', nullable: true, example: 1547),
                                                new OA\Property(property: 'death_year', type: 'integer', nullable: true, example: 1616),
                                            ],
                                            type: 'object'
                                        )
                                    ),
                                    new OA\Property(
                                        property: 'subjects',
                                        type: 'array',
                                        items: new OA\Items(type: 'string'),
                                        example: ['Spain -- Social life and customs -- 16th century -- Fiction']
                                    ),
                                ],
                                type: 'object'
                            )
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 400,
                description: 'La cadena de búsqueda está vacía.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Search query cannot be empty.'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    #[Route('/api/books', name: 'api_books_search', methods: ['GET'])]
    public function __invoke(Request $request, SearchBooks $searchBooks): JsonResponse
    {
        try {
            $query = (string) $request->query->get('query', '');

            $books = $searchBooks($query);

            return new JsonResponse([
                'data' => array_map(
                    fn ($book): array => [
                        'id' => $book->id(),
                        'title' => $book->title(),
                        'authors' => $book->authors(),
                        'subjects' => $book->subjects(),
                    ],
                    $books
                ),
            ]);
        } catch (\InvalidArgumentException $exception) {
            return new JsonResponse([
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
}
