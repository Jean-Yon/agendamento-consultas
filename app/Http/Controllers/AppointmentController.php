<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AppointmentController extends Controller
{
    #[OA\Get(
        path: '/appointments',
        summary: 'Listar agendamentos do usuário autenticado',
        tags: ['Agendamentos'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'date',
                in: 'query',
                required: false,
                description: 'Filtrar por data (formato: YYYY-MM-DD)',
                schema: new OA\Schema(type: 'string', example: '2026-06-15')
            ),
            new OA\Parameter(
                name: 'professional_id',
                in: 'query',
                required: false,
                description: 'Filtrar por profissional',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de agendamentos.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'date', type: 'string', example: '2026-06-15'),
                                    new OA\Property(property: 'time', type: 'string', example: '14:00'),
                                    new OA\Property(property: 'status', type: 'string', example: 'scheduled'),
                                ]
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Não autenticado.'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $query = Appointment::with(['professional'])
            ->where('user_id', $request->user()->id);

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        if ($request->filled('professional_id')) {
            $query->where('professional_id', $request->professional_id);
        }

        $appointments = $query->orderBy('date')->orderBy('time')->get();

        return response()->json([
            'success' => true,
            'data'    => AppointmentResource::collection($appointments),
        ], 200);
    }

    #[OA\Post(
        path: '/appointments',
        summary: 'Criar novo agendamento',
        tags: ['Agendamentos'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['professional_id', 'date', 'time'],
                properties: [
                    new OA\Property(property: 'professional_id', type: 'integer', example: 1),
                    new OA\Property(property: 'date', type: 'string', example: '2026-06-15'),
                    new OA\Property(property: 'time', type: 'string', example: '14:00'),
                    new OA\Property(property: 'notes', type: 'string', example: 'Consulta de rotina'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Agendamento criado com sucesso.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Agendamento criado com sucesso.'),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Horário ocupado ou erro de validação.'),
            new OA\Response(response: 401, description: 'Não autenticado.'),
        ]
    )]
    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $conflict = Appointment::where('professional_id', $request->professional_id)
            ->whereDate('date', $request->date)
            ->where('time', $request->time)
            ->where('status', Appointment::STATUS_SCHEDULED)
            ->exists();

        if ($conflict) {
            return response()->json([
                'success' => false,
                'message' => 'Este horário já está ocupado para o profissional selecionado.',
            ], 422);
        }

        $appointment = Appointment::create([
            'user_id'         => $request->user()->id,
            'professional_id' => $request->professional_id,
            'date'            => $request->date,
            'time'            => $request->time,
            'status'          => Appointment::STATUS_SCHEDULED,
        ]);

        $appointment->load('professional');

        return response()->json([
            'success' => true,
            'message' => 'Agendamento criado com sucesso.',
            'data'    => new AppointmentResource($appointment),
        ], 201);
    }

    #[OA\Get(
        path: '/appointments/{id}',
        summary: 'Detalhar um agendamento',
        tags: ['Agendamentos'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID do agendamento',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Detalhes do agendamento.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Agendamento não encontrado.'),
            new OA\Response(response: 401, description: 'Não autenticado.'),
        ]
    )]
    public function show(Request $request, Appointment $appointment): JsonResponse
    {
        if ($appointment->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Agendamento não encontrado.',
            ], 404);
        }

        $appointment->load('professional');

        return response()->json([
            'success' => true,
            'data'    => new AppointmentResource($appointment),
        ], 200);
    }

    #[OA\Patch(
        path: '/appointments/{id}/cancel',
        summary: 'Cancelar um agendamento',
        tags: ['Agendamentos'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID do agendamento',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Agendamento cancelado com sucesso.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Agendamento cancelado com sucesso.'),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Agendamento não pode ser cancelado.'),
            new OA\Response(response: 404, description: 'Agendamento não encontrado.'),
            new OA\Response(response: 401, description: 'Não autenticado.'),
        ]
    )]
    public function cancel(Request $request, Appointment $appointment): JsonResponse
    {
        if ($appointment->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Agendamento não encontrado.',
            ], 404);
        }

        if ($appointment->status !== Appointment::STATUS_SCHEDULED) {
            return response()->json([
                'success' => false,
                'message' => 'Somente agendamentos com status "scheduled" podem ser cancelados.',
            ], 422);
        }

        $appointment->update(['status' => Appointment::STATUS_CANCELED]);

        return response()->json([
            'success' => true,
            'message' => 'Agendamento cancelado com sucesso.',
            'data'    => new AppointmentResource($appointment),
        ], 200);
    }
}
