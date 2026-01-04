<?php

namespace App\Controllers;
use CodeIgniter\RESTful\ResourceController;
use App\Models\SeguridadRolModel;
use App\Models\SeguridadRolUsuarioModel;
use App\Models\SeguridadUsuarioModel;
use App\Models\SeguridadPermisoModel;
use App\Models\SeguridadPermisoRolModel;
use Config\Database;

class SeguridadPerfilController extends BaseController
{
    protected $rolModel;
	protected $rolUsuarioModel;
	protected $usuarioModel;
	protected $permisorolModel;
	protected $permisoModel;

    public function __construct()
    {        
        $this->rolModel = new SeguridadRolModel($db);	
		$this->rolUsuarioModel = new SeguridadRolUsuarioModel($db);	
		$this->usuarioModel = new SeguridadUsuarioModel($db);	
		$this->permisorolModel = new SeguridadPermisoRolModel($db);	
		$this->permisoModel = new SeguridadPermisoModel($db);
    }
       
    public function roles ($usuario = null)
	{
		$rolesUsuario = $this->rolUsuarioModel->where('id_usuario', $usuario['id_usuario'])->where('delete', 0)->findAll();
		$roles = array();
		foreach($rolesUsuario as $row){
			$dato = $this->rolModel->find($row['id_rol']);
			array_push($roles, $dato);
		}
		return $roles;
	}
	public function permisos ($roles)
	{
		$permisos = array();
		foreach ($roles as $rol){
			$permisosRol = $this->permisorolModel->where('id_rol', $rol['id_rol'])->findAll();
			foreach ($permisosRol as $row){
				$dato = $this->permisoModel->find($row['id_permiso']);
				array_push($permisos, $dato);
			}
		} 
		return $permisos;
	}
    public function login ($user = null, $password = null)
	{
		if (password_verify($password, $user['password'])){	
        //if ($password == $user['password']){		
			$roles = $this->roles($user);
			$permisos = $this->permisos($roles);
			$userLogin = array(
				'id_usuario' => $user['id_usuario'],
				'nombre_apellidos' => $user['nombre_apellidos'],
				'ci' => $user['ci'],
				'email' => $user['email'],
				'usuario' => $user['usuario'],				
				'roles' => $roles,
				'permisos' => $permisos,				
			);
			$sessionLogin = session(); 
            $sessionLogin->set($userLogin);
			return $userLogin;
		}else{
			return null;
		}
	}
    public function logout ()
    {
        $sessionLogout = session(); 
        $sessionLogout->destroy(); 
    } 
    
}
