<?php
namespace App\Models;
use CodeIgniter\Model;
class TechnicienModel extends Model
{
 protected $table = 'techniciens';
 protected $primaryKey = 'id_tech';
 protected $allowedFields = [
  'nom_tech','specialite'
 ];
}
