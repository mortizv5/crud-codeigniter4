<?php

namespace App\Models;

use CodeIgniter\Model;

class AlumnoCursoModel extends Model
{
    protected $table      = 'alumnos_cursos';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'alumno_id',
        'curso_id',
        'fecha_asignacion'
    ];

    // Helpers
    public function cursosPorAlumno(int $alumnoId): array
    {
        return $this->select('curso_id')->where('alumno_id', $alumnoId)->findColumn('curso_id') ?? [];
    }

    public function cantidadPorAlumno(int $alumnoId): int
    {
        return $this->where('alumno_id', $alumnoId)->countAllResults();
    }

    public function reemplazarAsignaciones(int $alumnoId, array $cursoIds): void
    {
        $this->where('alumno_id', $alumnoId)->delete();
        if (!empty($cursoIds)) {
            $rows = array_map(fn($cid) => ['alumno_id' => $alumnoId, 'curso_id' => (int)$cid], $cursoIds);
            $this->insertBatch($rows);
        }
    }
}