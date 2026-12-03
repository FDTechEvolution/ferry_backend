<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class PromotionResource extends JsonResource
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
            'code' => $this->code,
            'description' => $this->description,
            'image' => $this->image->path ?? '',
            'isactive' => $this->isactive,
            'isshow' => $this->isshow ?? 'N',
            'isdefault' => $this->isdefault,
            'created_at' => $this->created_at
                ? Carbon::parse($this->created_at)->format('d M Y h:i')
                : null,
        ];
    }
}
