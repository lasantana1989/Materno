<?php

namespace App\Models;

use CodeIgniter\Model;

class SeguridadUsuarioModel extends Model
{
    protected $table      = 'usuario';
    protected $primaryKey = 'id_usuario';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nombre_apellidos', 'ci', 'email','usuario', 'password','delete'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';
    
    protected $validationRules    = [
        'nombre_apellidos'=>'required',
        'ci'=>'required|numeric|min_length[11]|max_length[11]|is_unique[usuario.ci]',
        'email'=>'required|valid_email|is_unique[usuario.email]',
        'usuario'=>'required|alpha_numeric|min_length[3]|is_unique[usuario.usuario]',
        'password'=>'required|min_length[8]'        
    ];
    protected $validationMessages = [
        'nombre_apellidos'=>[
            'required'=>'Es obligatorio el nombre'
        ],
        'ci'=>[
            'required'=>'Es obligatorio el ci',
            'numeric'=>'El ci solo puede contener caracteres numericos',
            'min_length'=>'El ci debe tener 11 carácteres',
            'max_length'=>'El ci debe tener 11 carácteres',
            'is_unique' => 'El ci ya está en uso por otro usuario'
        ],
        'usuario'=>[
            'required'=>'Es obligatorio el usuario',
            'alpha_numeric'=>'El nombre solo puede contener carácteres alfanumericos',
            'min_length'=>'El nombre del rol debe tener más de 3 carácteres',
            'is_unique' => 'El nombre de usuario ya está en uso por otro usuario'
        ],
        'email'=>[
            'required'=>'Es obligatorio el email',
            'valid_email'=>'El email no es valido',
            'is_unique' => 'El email ya está en uso por otro usuario'
        ],
        'password'=>[
            'required'=>'Es obligatorio la contraseña',
            'min_length'=>'La contraseña debe tener más de 8 caracteres'
        ],
    ];
    protected $skipValidation     = false;
}