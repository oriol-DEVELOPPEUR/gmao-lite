<?php

namespace App\Controllers;
use App\Models\ConsommationPieceModel;
use App\Models\PieceModel;

class ConsommationPieceController extends BaseController
{
    protected $consommationModel;
    protected $pieceModel;

    public function __construct()
    {
        $this->consommationModel = new ConsommationPieceModel();
        $this->pieceModel = new PieceModel();
    }

    public function store()
    {
        // contrôle stock
        // insert consommation
        // update stock
    }
}
