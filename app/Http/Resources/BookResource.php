<?php

namespace App\Http\Resources;

use  App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'published_at' => $this->published_at,
            'isbn' => $this->isbn,
            'genre' => $this->genre,
            'total_copies' => $this->total_copies,
            'available_copies' => $this->available_copies,
            'cover_image' => $this->cover_image,
            'price' => $this->price,
            'status' => $this->status,
            'is_available' => $this->isAvailable(),
            'author' => new AuthorResource($this->whenLoaded('author')),
        ];
    }
}
