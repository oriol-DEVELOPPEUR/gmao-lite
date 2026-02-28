<?php
namespace App\Models;

use CodeIgniter\Model;

class InterventionModel extends Model
{
    protected $table = 'interventions';
    protected $primaryKey = 'id_interv';

    protected $allowedFields = [
        'id_demande',
        'id_equip',
        'date_intervention',
        'type_intervention'
    ];


    public function interventionsParEquipement()
    {
        return $this->select(
                'equipements.designation_equip, COUNT(*) AS total'
            )
            ->join('equipements', 'equipements.id_equip = interventions.id_equip')
            ->groupBy('equipements.id_equip')
            ->findAll();
    }

    public function countBytype()
    {

        return
        $this->select('type_intervention , COUNT(*) as total')
        ->groupBy('type_intervention')
        ->findAll();
    }


     public function topEquipementsInterventions()
{
    return $this->select(
            'equipements.designation_equip,
             COUNT(interventions.id_interv) as total_interventions'
        )
        ->join('equipements', 'equipements.id_equip = interventions.id_equip')
        ->groupBy('interventions.id_equip')
        ->orderBy('total_interventions', 'DESC')
        ->limit(5)
        ->findAll();
  }


}
