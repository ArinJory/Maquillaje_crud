<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\MaquillajeModel;

class Maquillaje extends BaseController
{
    public function index()
    {
 
        return view('maquillaje/listar');
    }

    public function create()
    {
        return view('maquillaje/create');
    }

    public function store()
    {
        $model = new MaquillajeModel();

        $img = $this->request->getFile('imagen');
        $newName = $img->getRandomName();
        $img->move('uploads/', $newName);

        $model->insert([
            'nombre' => $this->request->getPost('nombre'),
            'categoria' => $this->request->getPost('categoria'),
            'precio' => $this->request->getPost('precio'),
            'descripcion' => $this->request->getPost('descripcion'),
            'imagen' => $newName
        ]);

        return redirect()->to('/maquillaje');
    }

    public function edit($id)
    {
        $model = new MaquillajeModel();
        $data['producto'] = $model->find($id);
        return view('maquillaje/edit', $data);
    }

    public function update($id)
    {
        $model = new MaquillajeModel();

        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'categoria' => $this->request->getPost('categoria'),
            'precio' => $this->request->getPost('precio'),
            'descripcion' => $this->request->getPost('descripcion')
        ];

        if ($this->request->getFile('imagen')->isValid()) {
            $img = $this->request->getFile('imagen');
            $newName = $img->getRandomName();
            $img->move('uploads/', $newName);
            $data['imagen'] = $newName;
        }

        $model->update($id, $data);
        return redirect()->to('/maquillaje');
    }

    public function delete($id)
    {
        $model = new MaquillajeModel();
        $model->delete($id);
        return redirect()->to('/maquillaje');
    }
}
