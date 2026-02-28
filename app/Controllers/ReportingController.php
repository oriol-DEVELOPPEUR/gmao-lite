<?php

namespace App\Controllers;

use App\Models\DemandeMaintenanceModel;

class ReportingController extends BaseController
{
    protected $demandeModel;

    public function __construct()
    {
        $this->demandeModel = new DemandeMaintenanceModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();

        /* KPI */
        $data['demandesOuvertes'] =
            $this->demandeModel->where('statut_demande','OUVERT')->countAllResults();

        $data['demandesEnCours'] =
            $this->demandeModel->where('statut_demande','EN_COURS')->countAllResults();

        $data['demandesCloturees'] =
            $this->demandeModel->where('statut_demande','CLOTURER')->countAllResults();

        /* INTERVENTIONS */
        $data['interventionsParMois'] = $db->query("
            SELECT DATE_FORMAT(date_intervention,'%Y-%m') mois,
                   COUNT(*) total
            FROM interventions
            GROUP BY mois
            ORDER BY mois
        ")->getResultArray();

        /* COUT */
        $data['coutParMois'] = $db->query("
            SELECT DATE_FORMAT(i.date_intervention,'%Y-%m') mois,
                   COALESCE(SUM(cp.quantite*p.prix_unit),0) total
            FROM interventions i
            LEFT JOIN consommation_pieces cp ON cp.id_interv=i.id_interv
            LEFT JOIN pieces p ON p.id_piece=cp.id_piece
            GROUP BY mois
            ORDER BY mois
        ")->getResultArray();

        /* TOP EQUIPEMENTS */
        $data['equip'] = $db->query("
            SELECT e.designation_equip,
                   COUNT(*) total
            FROM interventions i
            JOIN equipements e ON e.id_equip=i.id_equip
            GROUP BY e.id_equip,e.designation_equip
            ORDER BY total DESC
            LIMIT 5
        ")->getResultArray();

        /* TOP PIECES */
        $data['pieces'] = $db->query("
            SELECT p.designation_piece,
                   SUM(cp.quantite) total
            FROM consommation_pieces cp
            JOIN pieces p ON p.id_piece=cp.id_piece
            GROUP BY p.id_piece,p.designation_piece
            ORDER BY total DESC
            LIMIT 5
        ")->getResultArray();

        /* STOCK CRITIQUE */
        $data['piecesCritiques'] = $db->query("
            SELECT designation_piece,stock_actuel,seuil_alerte
            FROM pieces
            WHERE stock_actuel<=seuil_alerte
        ")->getResultArray();

        return view('reporting/index',$data);
    }
}