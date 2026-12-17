<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'singkatan' => $this->singkatan,
            'kategori' => $this->kategori,
            'meta' => $this->meta,
            'deskripsi' => $this->deskripsi,
            'teknologi' => $this->teknologi ?? [],
            'peran' => $this->peran,
            'status' => $this->status,
            'tahun' => $this->tahun,
            'is_featured' => (bool) $this->is_featured,
            'urutan' => $this->urutan,
        ];
    }
}
