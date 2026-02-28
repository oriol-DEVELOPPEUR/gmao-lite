<?php
namespace App\Models;

use CodeIgniter\Model;

class PieceModel extends Model
{
    public function piecesSousSeuil()
    {
         // piece sous seuil (reporting/alerte)
        return $this->where('stock_actuel <= seuil_alerte')->findAll();
    }
    
    protected $table = 'pieces';
    protected $primaryKey = 'id_piece';

    protected $allowedFields = [
        'code_piece',
        'designation_piece',
        'prix_unit',
        'stock_actuel',
        'seuil_alerte'
    ];

    
    
   
}
