<?php

namespace App\Models;

use CodeIgniter\Model;

class DemandeMaintenanceModel extends Model
{
    protected $table = 'demandes_maintenance';
    protected $primaryKey = 'id_demande';

    protected $allowedFields = [
        'id_demande',
        'id_equip',
        'date_demande',
        'description',
        'statut_demande'
    ];


    public function demandesParEquipement()
    {
        return $this->select(
                'equipements.designation_equip, COUNT(*) AS total'
            )
            ->join('equipements', 'equipements.id_equip = demandes_maintenance.id_equip')
            ->groupBy('equipements.id_equip')
            ->findAll();
    }
}
