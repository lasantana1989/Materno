<?php

namespace App\Models;

use CodeIgniter\Model;

class SeguridadRolUsuarioModel extends Model
{
    protected $table      = 'rol_usuario';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['id_rol', 'id_usuario', 'delete'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';
    
    protected $validationRules    = [
        'id_rol'=>'required',
        'id_usuario'=>'required'
    ];
    protected $validationMessages = [
        'id_rol'=>[
            'required'=>'Es obligatorio el id del rol'
        ],
        'id_usuario'=>[
            'required'=>'Es obligatorio el id del usuario'
        ]
    ];
    protected $skipValidation     = false;

    
}
