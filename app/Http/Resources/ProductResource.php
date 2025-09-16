<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request)
    {
        return [

            'id'          => $this->id,
            'name'        => optional($this->productInfo)->name,
            'description' => optional($this->productInfo)->description,
            'price'       => optional($this->productInfo)->price,
            'image'       => optional($this->productInfo)->image,
        ];
    }
}
