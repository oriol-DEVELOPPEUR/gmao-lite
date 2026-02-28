<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\EquipementModel;


class EquipementController extends BaseController
{
    protected $equipementModel;

    public function __construct()
    {
        $this->equipementModel = new EquipementModel();
    }

    // Liste des équipements
    public function index()
    {
        $data['equipements'] = $this->equipementModel->findAll();
        return view('equipements/index', $data);
    }

    // Formulaire d'ajout
    public function create()
    {
        return view('equipements/create');
    }

    // Enregistrement
    public function store()
{
    $rules = [
        'code_equip' => 'required|min_length[2]',
        'designation_equip' => 'required|min_length[3]',
        'date_mise_service_equip' => 'required'
    ];

    if (! $this->validate($rules)) {
        return view('equipements/create', [
            'validation' => $this->validator
        ]);
    }

    $this->equipementModel->insert([
        'code_equip' => $this->request->getPost('code_equip'),
        'designation_equip' => $this->request->getPost('designation_equip'),
        'date_mise_service_equip' => $this->request->getPost('date_mise_service_equip'),
    ]);

    return redirect()
        ->to('/equipements')
        ->with('success', 'Équipement ajouté avec succès');
}
}
