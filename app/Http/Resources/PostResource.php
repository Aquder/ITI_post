<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'body'         => $this->body,
            'image'        => $this->image,
            'date_publish' => $this->date_publish,
            'category'     => new CategoryResource($this->whenLoaded('category')),
            'comments'     => CommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}
