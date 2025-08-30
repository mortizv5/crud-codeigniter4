<?php

namespace App\Controllers;

use App\Models\AlumnoModel;
use App\Models\CursoModel;
use App\Models\AlumnoCursoModel;
use CodeIgniter\Controller;

class AlumnoController extends Controller
{
    protected $alumnoModel;
    protected $cursoModel;
    protected $detalleModel;

    public function __construct()
    {
        $this->alumnoModel  = new AlumnoModel();
        $this->cursoModel   = new CursoModel();
        $this->detalleModel = new AlumnoCursoModel();
        helper(['form','url']);
    }

    public function index()
    {
        $alumnos = $this->alumnoModel->findAll();
        $cursos  = $this->cursoModel->findAll();

        // precalcular asignaciones y contadores
        $asignaciones = [];
        $contadores   = [];
        foreach ($alumnos as $a) {
            $ids = $this->detalleModel->cursosPorAlumno((int)$a['alumno']);
            $asignaciones[$a['alumno']] = $ids;
            $contadores[$a['alumno']]   = count($ids);
        }

        return view('alumnos/index', [
            'alumnos'      => $alumnos,
            'cursos'       => $cursos,
            'asignaciones' => $asignaciones,
            'contadores'   => $contadores
        ]);
    }

    public function create()
    {
        return view('alumnos/create');
    }

    public function store()
    {
        $this->alumnoModel->save([
            'nombre'   => $this->request->getPost('nombre'),
            'apellido' => $this->request->getPost('apellido'),
            'direccion'=> $this->request->getPost('direccion'),
            'movil'    => $this->request->getPost('movil'),
            'email'    => $this->request->getPost('email'),
            'user'     => 'admin',
            'inactivo' => $this->request->getPost('inactivo') ? 1 : 0,
        ]);

        return redirect()->to('/alumnos');
    }

    public function edit($id)
    {
        $alumno = $this->alumnoModel->find($id);
        if (!$alumno) return redirect()->to('/alumnos');
        return view('alumnos/edit', ['alumno' => $alumno]);
    }

    public function update($id)
    {
        $this->alumnoModel->update($id, [
            'nombre'   => $this->request->getPost('nombre'),
            'apellido' => $this->request->getPost('apellido'),
            'direccion'=> $this->request->getPost('direccion'),
            'movil'    => $this->request->getPost('movil'),
            'email'    => $this->request->getPost('email'),
            'user'     => 'admin',
            'inactivo' => $this->request->getPost('inactivo') ? 1 : 0,
        ]);
        return redirect()->to('/alumnos');
    }

    public function delete($id)
    {
        $this->alumnoModel->delete($id);
        return redirect()->to('/alumnos');
    }
}