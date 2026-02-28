<?php
namespace App\Models;
use CodeIgniter\Model;
class EquipementModel extends Model
{
 protected $table = 'equipements';
 protected $primaryKey = 'id_equip';
 protected $allowedFields = [
 'code_equip', 'designation_equip','date_mise_service_equip'
 ];
 protected $useTimestamps = false;
}
