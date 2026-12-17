<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $projects = Project::query()
            ->when($request->filled('search'), function ($q) use ($request): void {
                $term = '%'.$request->string('search')->toString().'%';
                $q->where(function ($sub) use ($term): void {
                    $sub->where('nama', 'like', $term)
                        ->orWhere('kategori', 'like', $term)
                        ->orWhere('deskripsi', 'like', $term);
                });
            })
            ->latest('id')
            ->get();

        return ProjectResource::collection($projects);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama' => 'required|string|max:150',
            'singkatan' => 'nullable|string|max:10',
            'kategori' => 'required|string|max:80',
            'meta' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'teknologi' => 'nullable|array',
            'peran' => 'nullable|string|max:80',
            'status' => 'nullable|string|max:50',
            'link_url' => 'nullable|string',
            'link_text' => 'nullable|string|max:100',
            'fitur_kunci' => 'nullable|array',
            'tahun' => 'nullable|string|max:50',
            'is_featured' => 'nullable|boolean',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $data['singkatan'] = $data['singkatan'] ?? strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $data['nama']) ?: 'PRJ', 0, 3));
        $data['status'] = $data['status'] ?? 'Aktif';
        $data['is_featured'] = $data['is_featured'] ?? false;
        $data['urutan'] = $data['urutan'] ?? 0;

        $project = Project::create($data);

        return (new ProjectResource($project))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Project $project): ProjectResource
    {
        return new ProjectResource($project);
    }

    public function update(Request $request, Project $project): ProjectResource
    {
        $data = $request->validate([
            'nama' => 'sometimes|required|string|max:150',
            'singkatan' => 'sometimes|nullable|string|max:10',
            'kategori' => 'sometimes|required|string|max:80',
            'meta' => 'sometimes|nullable|string|max:100',
            'deskripsi' => 'sometimes|nullable|string',
            'teknologi' => 'sometimes|nullable|array',
            'peran' => 'sometimes|nullable|string|max:80',
            'status' => 'sometimes|nullable|string|max:50',
            'link_url' => 'sometimes|nullable|string',
            'link_text' => 'sometimes|nullable|string|max:100',
            'fitur_kunci' => 'sometimes|nullable|array',
            'tahun' => 'sometimes|nullable|string|max:50',
            'is_featured' => 'sometimes|boolean',
            'urutan' => 'sometimes|integer|min:0',
        ]);

        $project->update($data);

        return new ProjectResource($project);
    }

    public function destroy(Project $project): JsonResponse
    {
        $project->delete();

        return response()->json(null, 204);
    }
}
