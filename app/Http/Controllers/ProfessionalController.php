<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfessionalRequest;
use App\Http\Resources\ProfessionalResource;
use App\Models\Professional;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class ProfessionalController extends Controller
{
    #[OA\Get(
        path: '/professionals',
        summary: 'Listar todos os profissionais',
        tags: ['Profissionais'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de profissionais.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'name', type: 'string', example: 'Dr. Carlos Souza'),
                                    new OA\Property(property: 'specialty', type: 'string', example: 'Cardiologia'),
                                ]
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Não autenticado.'),
        ]
    )]
    public function index(): JsonResponse
    {
        $professionals = Professional::all();

        return response()->json([
            'success' => true,
            'data'    => ProfessionalResource::collection($professionals),
        ], 200);
    }

    #[OA\Post(
        path: '/professionals',
        summary: 'Cadastrar novo profissional',
        tags: ['Profissionais'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'specialty'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Dr. Carlos Souza'),
                    new OA\Property(property: 'specialty', type: 'string', example: 'Cardiologia'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Profissional cadastrado com sucesso.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Profissional cadastrado com sucesso.'),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Erro de validação.'),
            new OA\Response(response: 401, description: 'Não autenticado.'),
        ]
    )]
    public function store(StoreProfessionalRequest $request): JsonResponse
    {
        $professional = Professional::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Profissional cadastrado com sucesso.',
            'data'    => new ProfessionalResource($professional),
        ], 201);
    }

    #[OA\Get(
        path: '/professionals/{id}',
        summary: 'Detalhar um profissional',
        tags: ['Profissionais'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID do profissional',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Detalhes do profissional.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Profissional não encontrado.'),
            new OA\Response(response: 401, description: 'Não autenticado.'),
        ]
    )]
    public function show(Professional $professional): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => new ProfessionalResource($professional),
        ], 200);
    }
}
