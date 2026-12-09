<?php

declare(strict_types=1);

namespace App\Items;

use Wispr\Map\Get;
use Wispr\Map\Post;
use Wispr\Request;
use Wispr\Response;
use Wispr\Validation\Validator;

/**
 * A collection endpoint with no storage behind it.
 *
 * The skeleton shows the shape of a write: read the body, validate it, answer
 * 201 with the created resource, or 422 with every field error. Persistence is
 * the application's choice, so this example keeps nothing between requests.
 */
final class ItemsController
{
    #[Get('/items')]
    public function index(): Response
    {
        // In-memory state would be a lie in a stateless API: it disappears
        // with the request. A real app injects its repository here.
        return Response::json(['items' => []]);
    }

    #[Post('/items')]
    public function store(Request $request, Validator $validator): Response
    {
        $input = $this->payload($request);

        $errors = $validator->validate(
            ['name' => $input['name'] ?? null],
            ['name' => ['required', 'string', 'min:2', 'max:80']],
        );

        if (!$errors->isEmpty()) {
            return Response::json(['errors' => $errors->all()], 422);
        }

        return Response::json([
            'id' => bin2hex(random_bytes(8)),
            'name' => $input['name'],
            'createdAt' => date(DATE_ATOM),
        ], 201);
    }

    /**
     * Wispr\Request carries query and parsed-form values; a JSON body is read
     * at the edge, once, before validation. Form-encoded clients still work
     * because the fallback is the parsed post array.
     *
     * @return array<string, mixed>
     */
    private function payload(Request $request): array
    {
        if (str_contains($request->header('content-type') ?? '', 'application/json')) {
            $decoded = json_decode((string) file_get_contents('php://input'), true);

            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return $request->post;
    }
}
