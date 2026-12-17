<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SkillResource;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SkillApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $skills = Skill::query()
            ->when($request->filled('search'), function ($q) use ($request): void {
                $term = '%'.$request->string('search')->toString().'%';
                $q->where(function ($sub) use ($term): void {
                    $sub->where('judul', 'like', $term)
                        ->orWhere('kategori', 'like', $term)
                        ->orWhere('detail', 'like', $term);
                });
            })
            ->ordered()
            ->get();

        return SkillResource::collection($skills);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kategori' => 'required|string|max:50',
            'judul' => 'required|string|max:100',
            'detail' => 'required|string',
            'level' => 'required|integer|min:0|max:100',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $data['urutan'] = $data['urutan'] ?? 0;

        $skill = Skill::create($data);

        return (new SkillResource($skill))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Skill $skill): SkillResource
    {
        return new SkillResource($skill);
    }

    public function update(Request $request, Skill $skill): SkillResource
    {
        $data = $request->validate([
            'kategori' => 'sometimes|required|string|max:50',
            'judul' => 'sometimes|required|string|max:100',
            'detail' => 'sometimes|required|string',
            'level' => 'sometimes|required|integer|min:0|max:100',
            'urutan' => 'sometimes|integer|min:0',
        ]);

        $skill->update($data);

        return new SkillResource($skill);
    }

    public function destroy(Skill $skill): JsonResponse
    {
        $skill->delete();

        return response()->json(null, 204);
    }
}
