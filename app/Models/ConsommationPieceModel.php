<?php
namespace App\Models;

use CodeIgniter\Model;

class ConsommationPieceModel extends Model
{
    protected $table = 'consommation_pieces';
    protected $primaryKey = 'id_consom';

    protected $allowedFields = [
        'id_interv',
        'id_piece',
        'quantite',
        'cout_total'
    ];

 public function consommationParPiece()
    {
        return $this->select(
                'pieces.designation_piece,
                 SUM(consommation_pieces.quantite) AS quantite_totale,
                 SUM(consommation_pieces.cout_total) AS cout_total'
            )
            ->join('pieces', 'pieces.id_piece = consommation_pieces.id_piece')
            ->groupBy('consommation_pieces.id_piece')
            ->findAll();
    }

    
    public function coutTotalPieces()
    {
         $result = $this->selectSum('cout_total')
        ->first();
        return $result['cout_total'] ?? 0;
    }



     public function coutMaintenanceParMois()
{
    return $this->select(
            "DATE_FORMAT(interventions.date_intervention, '%m-%Y') as mois,
             SUM(consommation_pieces.cout_total) as cout_total"
        )
        ->join('interventions', 'interventions.id_interv = consommation_pieces.id_interv')
        ->groupBy("DATE_FORMAT(interventions.date_intervention, '%m-%Y')")
        ->orderBy('mois', 'ASC')
        ->findAll();
}

    public function topPiecesConsommees()
{
    return $this->select(
            'pieces.designation_piece,
             SUM(consommation_pieces.quantite) as total_qte,
             SUM(consommation_pieces.cout_total) as total_cout'
        )
        ->join('pieces', 'pieces.id_piece = consommation_pieces.id_piece')
        ->groupBy('consommation_pieces.id_piece')
        ->orderBy('total_qte', 'DESC')
        ->limit(5)
        ->findAll();
}

}
