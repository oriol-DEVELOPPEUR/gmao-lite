<?php

namespace App\Controllers;

use App\Models\PieceModel;

class PieceController extends BaseController
{
    protected $pieceModel;

    public function __construct()
    {
        $this->pieceModel = new PieceModel();
    }

    // 📄 Liste des pièces
    public function index()
    {
        $data['pieces'] = $this->pieceModel->findAll();
        foreach($data['pieces'] as &$p){
            $p['is_critique'] = $p['stock_actuel'] <= $p['seuil_alerte'];
        }
        return view('pieces/index', $data);
    }

    // ➕ Formulaire d'ajout
    public function create()
    {
        return view('pieces/create');
    }

    // 💾 Enregistrement pièce
    public function store()
    {
        $this->pieceModel->insert([
            'code_piece'        => $this->request->getPost('code_piece'),
            'designation_piece' => $this->request->getPost('designation_piece'),
            'prix_unit'         => $this->request->getPost('prix_unit'),
            'stock_actuel'      => $this->request->getPost('stock_actuel'),
            'seuil_alerte'      => $this->request->getPost('seuil_alerte'),
        ]);

        return redirect()->to('/pieces')->with('success', 'Pièce ajoutée au stock');
    }
}
