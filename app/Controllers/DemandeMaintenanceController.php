<?php

namespace App\Controllers;

use App\Models\DemandeMaintenanceModel;
use App\Models\EquipementModel;

class DemandeMaintenanceController extends BaseController
{
    protected $demandeModel;
    protected $equipementModel;

    public function __construct()
    {
        $this->demandeModel   = new DemandeMaintenanceModel();
        $this->equipementModel = new EquipementModel();
    }

    // Liste des demandes
    public function index()
    {
        $data['demandes'] = $this->demandeModel
            //->select('demandes_maintenance.*, equipements.designation_equip')
           // ->join('equipements', 'equipements.id_equip = demandes_maintenance.id_equip')
            ->findAll();

        return view('demandes/index', $data);
    }

    // Formulaire
    public function create()
    {
        $data['equipements'] = $this->equipementModel->findAll();
        return view('demandes/create', $data);
    }

    // Enregistrement
    public function store()
    {
        $this->demandeModel->insert([
            'id_equip'      => $this->request->getPost('id_equip'),
            'designation_equip'      => $this->request->getPost('designation_equip'),
            'date_demande'  => $this->request->getPost('date_demande'),
            'description'   => $this->request->getPost('description'),
            'statut_demande'  => $this->request->getPost('statut_demande')??'OUVERTE']);

        return redirect()->to('/demandes');
    }

    // Clôture
    public function close($id_demande)
    {
      
 $this->demandeModel->update($id_demande, ['statut_demande' => 'CLOTURER']);
     return redirect()->to('/demandes')->with('success', 'Demande enregistrée');
    }
}
