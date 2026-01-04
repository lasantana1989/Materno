<?php

namespace App\Models;

use CodeIgniter\Model;

class SeguridadPermisoModel extends Model
{
    protected $table      = 'permiso';
    protected $primaryKey = 'id_permiso';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nombre_permiso', 'descripcion', 'estado','delete'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';
    
    protected $validationRules    = [
        'nombre_permiso'=>'required|min_length[3]',        
        'descripcion'=>'required',
        'estado'=>'required'         
    ];
    protected $validationMessages = [
        'nombre_permiso'=>[
            'required'=>'Es obligatorio el nombre del permiso',
            'min_length'=>'El nombre debe tener más de 3 carácteres'
        ],
        'descripcion'=>[
            'required'=>'Es obligatorio la descripción del permiso'                        
        ],
        'estado'=>[
            'required'=>'Es obligatorio el estado que tiene el permiso'           
        ], 
    ];
    protected $skipValidation     = false;
}