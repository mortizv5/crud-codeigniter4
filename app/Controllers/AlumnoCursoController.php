<?php

namespace App\Controllers;

use App\Models\AlumnoCursoModel;
use App\Models\CursoModel;
use CodeIgniter\Controller;

class AlumnoCursoController extends Controller
{
    protected $detalleModel;
    protected $cursoModel;

    public function __construct()
    {
        $this->detalleModel = new AlumnoCursoModel();
        $this->cursoModel   = new CursoModel();
        helper(['form','url']);
    }

    // Guarda asignaciones desde el modal (checkboxes)
    public function store()
    {
        $alumnoId = (int)$this->request->getPost('alumno_id');
        $cursos   = $this->request->getPost('cursos') ?? [];
        $this->detalleModel->reemplazarAsignaciones($alumnoId, $cursos);
        return redirect()->to('/alumnos');
    }

    // Devuelve JSON con los cursos asignados (para usos AJAX/consulta)
    public function list($alumnoId)
    {
        $asignados = $this->detalleModel->cursosPorAlumno((int)$alumnoId);
        $cursos = $this->cursoModel
            ->select('curso as id, nombre')
            ->whereIn('curso', $asignados ?: [0]) // evita lista vacía
            ->findAll();

        return $this->response->setJSON([
            'alumno_id' => (int)$alumnoId,
            'asignados' => $asignados,
            'cursos'    => $cursos,
        ]);
    }
}