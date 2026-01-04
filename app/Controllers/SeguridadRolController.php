<?php

namespace App\Controllers;
use CodeIgniter\RESTful\ResourceController;
use App\Models\SeguridadRolModel;
use App\Models\SeguridadPermisoModel;
use App\Models\SeguridadPermisoRolModel;
use App\Models\SeguridadRolUsuarioModel;
use App\Models\SeguridadUsuarioModel;
use Config\Database;


class SeguridadRolController extends ResourceController
{    
    protected $rolModel;
	protected $rolUsuarioModel;
	protected $usuarioModel;
	protected $permisorolModel;
	protected $permisoModel;
	protected $format = 'json';
	
	public function __construct()
    {        
        $this->rolModel = new SeguridadRolModel($db);
		$this->permisorolModel = new SeguridadPermisoRolModel($db);	
		$this->permisoModel = new SeguridadPermisoModel($db);
		$this->rolUsuarioModel = new SeguridadRolUsuarioModel($db);	
		$this->usuarioModel = new SeguridadUsuarioModel($db);	
    }
	
	public function index()
    {
        $roles = $this->rolModel->where('delete', 0)->findAll();
		if($roles != null){
			return $this->genericRespond($roles, "Success", 200);
		}else{
			return $this->genericRespond(null, "No se encuentran roles", 500);
		}
		
    }
	public function eliminados()
    {
        $roles = $this->rolModel->where('delete', 1)->findAll();
		if($roles != null){
			return $this->genericRespond($roles, "Success", 200);
		}else{
			return $this->genericRespond(null, "No se encuentran roles eliminados", 500);
		}
		
    }
	public function show($id_rol = null)
    {
        if ($id_rol == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}else {
			$rol = $this->rolModel->find($id_rol);
			if(!$rol){
				return $this->genericRespond(null, "El ID no existe", 500);
			}else {
				return $this->genericRespond($rol, "Success", 200);
			}			
		}		
    }
	public function showEstado($estado = null)
    {
        if ($estado == null) {
			return $this->genericRespond(null, "Debe proporcionar un valor", 500);
		}else {
			$roles = $this->rolModel->where('estado', 'Activo')->findAll();
			if(!$roles){
				return $this->genericRespond(null, "No hay roles con este estado", 500);
			}else {
				return $this->genericRespond($roles, "Success", 200);
			}			
		}		
    }
    public function create()
	{
		$form = $this->request->getJSON(true);
		$datos = array (
			'nombre_rol' => $form['nombre_rol'],
			'estado' => 'Activo',
		);
		if ($this->rolModel->save($datos)===false){			
			return $this->genericRespond(null, $this->rolModel->errors(), 500);
		}else {
			return $this->genericRespond(null, 'Success', 200);
		}    
	}	
	public function update ($id_rol = null)
	{
		$form = $this->request->getJSON(true);
		if (empty($form)){
			return $this->genericRespond(null, "Nada que actualizar", 500);
		}
		$rol = $this->rolModel->find($id_rol);
		if($rol==null){
			return $this->genericRespond(null, "No existe un rol con el ID", 500);
		}else{
			if($this->rolModel->update($id_rol,$form)===false){
				return $this->genericRespond(null, $this->rolModel->errors(), 500);
			}else{
				return $this->genericRespond(null, 'Success', 200);
			}
		}
	}
	
	public function borrar($id_rol = null)
	{
		if ($id_rol == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}else {
			$rol = $this->rolModel->find($id_rol);
			if ($rol==null){
				return $this->genericRespond(null, "El ID no existe", 500);
			}else{
				$this->rolModel->update($id_rol,['delete'=>1]);
				$this->rolModel->update($id_rol,['estado'=>'Inactivo']);
				if($this->rolModel->errors()){
					return $this->genericRespond(null, $this->rolModel->errors(), 500);
				}else{
					return $this->genericRespond(null, 'Success', 200);
				} 
			}
						
		}	
	}
	public function reingresar($id_rol = null)
	{
		if ($id_rol == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}else {
			$rol = $this->rolModel->find($id_rol);
			if ($rol==null){
				return $this->genericRespond(null, "El ID no existe", 500);
			}else{
				$this->rolModel->update($id_rol,['delete'=>0]);
				$this->rolModel->update($id_rol,['estado'=>'Activo']);
				if($this->rolModel->errors()){
					return $this->genericRespond(null, $this->rolModel->errors(), 500);
				}else{
					return $this->genericRespond(null, 'Success', 200);
				} 
			}
						
		}	
	}
	public function delete($id_rol = null)
	{
		if ($id_rol == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}
		$rol = $this->rolModel->find($id_rol);
		if ($rol == null){
				return $this->genericRespond(null, "No existe un rol con el ID", 500);
		}
		$permisos = $this->permisorolModel->where('id_rol', $id_rol)->findALl();
		if($permisos){
			return $this->genericRespond(null, "Este rol tiene asignado permisos", 500);
		}		
		$this->rolModel->delete($id_rol);
		if($this->rolModel->errors()){
			return $this->genericRespond(null, $this->rolModel->errors(), 500);
		}else{
			return $this->genericRespond(null, 'Success', 200);
		}	
	}
	public function asignarPermiso ($id_permiso = null, $id_rol = null)
	{
		if($id_rol == null || $id_permiso == null){
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}else {
			$rol = $this->rolModel->find($id_rol);
			$permiso = $this->permisoModel->find($id_permiso);
			
			if($rol==null || $permiso == null){
				return $this->genericRespond(null, "Uno de los ID proporcionados no existe", 500);
			}else{
				$datos = array (
					'id_permiso' => $id_permiso,
					'id_rol' => $id_rol,
				);
				$rolPermiso = $this->permisorolModel->where('id_rol', $id_rol)->where('id_permiso', $id_permiso)->findAll();
				if($rolPermiso){
					return $this->genericRespond(null, "El permiso ya ha sido asignado a este rol", 500);
				}else {
					if ($this->permisorolModel->save($datos)===false){			
						return $this->genericRespond(null, $this->permisorolModel->errors(), 500);
					}else {
						return $this->genericRespond(null, 'Success', 200);
					}
				}
				
			}			
		}		     
	}
	public function rolPermisos ($id_rol = null)
	{
		if ($id_rol == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}else {
			$rol = $this->rolModel->find($id_rol);
			if ($rol == null){
				return $this->genericRespond(null, "No existe un rol con el ID", 500);
			}else {
				$permisosRol = $this->permisorolModel->where('id_rol', $id_rol)->where('delete', 0)->findAll();
				$permisos = array();
				foreach ($permisosRol as $row){
					$dato = $this->permisoModel->find($row['id_permiso']);
					array_push($permisos, $dato);
				}
				return $this->genericRespond($permisos, 'Success', 200);
			}			
		}
	}
	public function rolUsuarios ($id_rol = null)
	{
		if ($id_rol == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}
		$rol = $this->rolModel->find($id_rol);
		if ($rol == null){
			return $this->genericRespond(null, "No existe un rol con el ID", 500);
		}
		$usariosRol = $this->rolUsuarioModel->where('id_rol', $id_rol)->where('delete', 0)->findAll();
		$usuarios = array();
		foreach ($usariosRol as $row){
			$dato = $this->usuarioModel->find($row['id_usuario']);
			array_push($usuarios, $dato);
		}
		return $this->genericRespond($usuarios, 'Success', 200);
	}    
}