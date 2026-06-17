<?php

namespace App\Book\Infrastructure\Http\Controller;

use App\Book\Application\GetBook\GetBook;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class GetBookController
{
    #[OA\Get(
        path: '/api/books/{id}',
        summary: 'Obtener un libro por ID',
        description: 'Devuelve el detalle de un libro concreto usando su identificador de Gutendex.',
        tags: ['Books'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Identificador del libro.',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer', example: 2000)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Detalle del libro.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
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
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 400,
                description: 'El ID no es válido.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Book id must be greater than zero.'),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Libro no encontrado.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Book not found.'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    #[Route('/api/books/{id}', name: 'api_books_get', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function __invoke(int $id, GetBook $getBook): JsonResponse
    {
        try {
            $book = $getBook($id);

            if ($book === null) {
                return new JsonResponse([
                    'error' => 'Book not found.',
                ], 404);
            }

            return new JsonResponse([
                'data' => [
                    'id' => $book->id(),
                    'title' => $book->title(),
                    'authors' => $book->authors(),
                    'subjects' => $book->subjects()
                ],
            ]);
        } catch (\InvalidArgumentException $exception) {
            return new JsonResponse([
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
}
