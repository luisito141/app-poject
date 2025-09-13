<?php

namespace App\Imports;

use App\Models\Atleta;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\Auth;

class AtletasImport implements ToModel
{
    public function model(array $row)
    {
        // Evitar la primera fila si tiene encabezados
        if ($row[0] === 'nombre') {
            return null;
        }

        return new Atleta([
            'organizacion_id' => Auth::id(), // organización actual
            'nombre' => $row[0],
            'apellido' => $row[1],
            'fecha_nacimiento' => $row[2],
            'genero' => $row[3],
            'documento' => $row[4],
        ]);
    }
     public function rules(): array
    {
        return [
            '5' => 'nullable|string|max:20|unique:atletas,documento',
        ];
    }

    public function customValidationMessages()
    {
        return [
            '5.unique' => 'El documento ya está registrado en otro atleta (fila :attribute).',
        ];
    }

}
