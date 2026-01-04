<?php

namespace App\Models;

use CodeIgniter\Model;

class SeguridadPermisoRolModel extends Model
{
    protected $table      = 'permiso_rol';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['id_permiso', 'id_rol', 'delete'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';
    
    protected $validationRules    = [
        'id_permiso'=>'required',
        'id_rol'=>'required'
    ];
    protected $validationMessages = [
        'id_permiso'=>[
            'required'=>'Es obligatorio el id del usuario'
        ],
        'id_rol'=>[
            'required'=>'Es obligatorio el id del rol'
        ]
        
    ];
    protected $skipValidation     = false;

    
}
