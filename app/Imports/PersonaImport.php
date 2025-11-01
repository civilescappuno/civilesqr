<?php

namespace App\Imports;
use App\Models\Persona;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PersonaImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $email = $row['email'];
        $existingPersona = Persona::where('email', $email)->first();

        if ($existingPersona) {
            // Si la persona ya existe, actualiza sus datos en lugar de insertar un nuevo registro
            $existingPersona->update([
                'nombres' => $row['nombres'],
                'paterno' => $row['paterno'],
                'materno' => $row['materno'],
                'telefono' => $row['telefono'],
                'direccion' => $row['direccion'],
                // ... otros campos según sea necesario
            ]);

            return $existingPersona; // Retorna la persona existente
        }

        // Si la persona no existe, crea un nuevo registro
        return new Persona([
            'dni' => $row['dni'],
            'nombres' => $row['nombres'],
            'paterno' => $row['paterno'],
            'materno' => $row['materno'],
            'email' => $row['email'],
            'telefono' => $row['telefono'],
            'direccion' => $row['direccion'],
            // ... otros campos según sea necesario
        ]);
    }
}


