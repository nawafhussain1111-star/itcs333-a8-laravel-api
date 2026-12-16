<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Validation rules shared by store and update.
     */
    private function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    /**
     * GET /api/items — list all items.
     */
    public function index(): JsonResponse
    {
        return response()->json(['data' => Item::orderBy('id')->get()], 200);
    }

    /**
     * POST /api/items — create an item (422 on validation failure).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());
        $item = Item::create($validated);

        return response()->json(['data' => $item], 201);
    }

    /**
     * GET /api/items/{id} — show one item (404 if missing).
     */
    public function show(string $id): JsonResponse
    {
        $item = Item::find($id);
        if (! $item) {
            return response()->json(['message' => 'Item not found.'], 404);
        }

        return response()->json(['data' => $item], 200);
    }

    /**
     * PUT /api/items/{id} — update an item (404 if missing, 422 on validation failure).
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $item = Item::find($id);
        if (! $item) {
            return response()->json(['message' => 'Item not found.'], 404);
        }

        $validated = $request->validate($this->rules());
        $item->update($validated);

        return response()->json(['data' => $item->fresh()], 200);
    }

    /**
     * DELETE /api/items/{id} — delete an item (404 if missing).
     */
    public function destroy(string $id): JsonResponse
    {
        $item = Item::find($id);
        if (! $item) {
            return response()->json(['message' => 'Item not found.'], 404);
        }

        $item->delete();

        return response()->json(['message' => 'Item deleted.'], 200);
    }
}
