<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LibroResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'titulo'=>$this->titulo,
            'autor'=>$this->autor,            
            'anio_publicacion'=>$this->anio_publicacion,
            'genero'=>$this->genero,
            'disponibilidad'=>$this->disponibilidad,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at                 
        ];
    }
}
