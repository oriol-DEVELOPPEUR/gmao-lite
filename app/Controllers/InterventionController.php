<?php

namespace App\Controllers;

use App\Models\InterventionModel;
use App\Models\DemandeMaintenanceModel;
use App\Models\PieceModel;
use App\Models\ConsommationPieceModel;
use App\Models\EquipementModel;


class InterventionController extends BaseController
{
    protected $interventionModel;
    protected $demandeModel;
    protected $pieceModel;
    protected $consommationPieceModel;
    protected $equipementModel;

    public function __construct()
    {
        $this->interventionModel = new InterventionModel();
        $this->demandeModel = new DemandeMaintenanceModel();
        $this->pieceModel = new PieceModel();
        $this->consommationPieceModel = new ConsommationPieceModel();
        $this->equipementModel = new EquipementModel();
    }

    /**
     * Liste des interventions
     */
   public function index()
{
    $interventionModel = $this->interventionModel
        ->select('interventions.*, equipements.designation_equip')
        ->join('demandes_maintenance', 'demandes_maintenance.id_demande = interventions.id_demande')
        ->join('equipements', 'equipements.id_equip = demandes_maintenance.id_equip');

    $data = [
        'interventions' => $interventionModel->paginate(5),
        'pager' => $interventionModel->pager
    ];

    return view('interventions/index', $data);
}


    /**
     * Formulaire de création d'une intervention
     */
    public function create()
    
      {     
       
        $data['demandes'] = $this->demandeModel->findAll();
        $data['equipements'] = $this->equipementModel->findAll();
         $data['pieces']     = $this->pieceModel->findAll();
        return view('interventions/create', $data);
    }

    /**
     * Enregistrement d'une intervention
     */     
public function store()
{
    $db = \Config\Database::connect();
    $db->transStart();

    $piecesConsommees = $this->request->getPost('pieces');

    // Vérification globale du stock
    foreach ($piecesConsommees as $ligne) {
        $piece = $this->pieceModel->find($ligne['id_piece']);

        if ($ligne['quantite'] > $piece['stock_actuel']) {
            $db->transRollback();
            return redirect()->back()->with(
                'error',
                'Stock insuffisant pour la pièce : ' . $piece['designation_piece']
            );
        }
    }

    // Création intervention
    $idIntervention = $this->interventionModel->insert([
        'id_demande'        => $this->request->getPost('id_demande'),
        'id_equip'     => $this->request->getPost('id_equip'),
        'type_intervention' => $this->request->getPost('type_intervention'),
        'date_intervention' => $this->request->getPost('date_intervention') ?? date('d-m-Y')
    ]);

    // Consommation + mise à jour stock
    foreach ($piecesConsommees as $ligne) {
        $piece = $this->pieceModel->find($ligne['id_piece']);

        $coutTotal = $ligne['quantite'] * $piece['prix_unit'];

        $this->consommationPieceModel->insert([
            'id_interv' => $idIntervention,
            'id_piece'        => $ligne['id_piece'],
            'quantite'        => $ligne['quantite'],
            'cout_total'      => $coutTotal
        ]);

        $this->pieceModel->update($ligne['id_piece'], [
            'stock_actuel' => $piece['stock_actuel'] - $ligne['quantite']
        ]);
    }

    $db->transComplete();

    return redirect()->to('/interventions')
        ->with('success', 'Intervention enregistrée');
}

     
}
