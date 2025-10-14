<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTodoRequest;
use App\Models\Todo;
use Illuminate\Http\JsonResponse;

class TodoController extends Controller
{
    /**
     * Store a newly created todo resource in storage.
     */
    public function store(StoreTodoRequest $request): JsonResponse
    {
        $attributes = $request->validated();

        /** @var \App\Models\Todo $todo */
        $todo = Todo::query()->create($attributes);

        return response()->json([
            'data' => [
                'id' => $todo->getKey(),
                'title' => $todo->title,
                'description' => $todo->description,
                'status' => $todo->status->value,
                'created_at' => $todo->created_at?->toJSON(),
                'updated_at' => $todo->updated_at?->toJSON(),
            ],
        ], 201);
    }
}
