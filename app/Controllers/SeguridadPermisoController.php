<?php

namespace App\Controllers;
use CodeIgniter\RESTful\ResourceController;
use App\Models\SeguridadRolModel;
use App\Models\SeguridadPermisoModel;
use App\Models\SeguridadPermisoRolModel;
use Config\Database;

class SeguridadPermisoController extends ResourceController
{    
    protected $rolModel;
	protected $permisoModel;
	protected $permisorolModel;
	protected $format = 'json';
	
	public function __construct()
    {        
        $this->rolModel = new SeguridadRolModel($db);	
		$this->permisoModel = new SeguridadPermisoModel($db);	
		$this->permisorolModel = new SeguridadPermisoRolModel($db);	
    }
	public function index()
    {
        $permisos = $this->permisoModel->where('delete', 0)->findAll();
		if($permisos != null){
			return $this->genericRespond($permisos, "Success", 200);
		}else{
			return $this->genericRespond(null, "No se encuentran permisos", 500);
		}
		
    }	
	public function eliminados()
    {
        $permisos = $this->permisoModel->where('delete', 1)->findAll();
		if($permisos != null){
			return $this->genericRespond($permisos, "Success", 200);
		}else{
			return $this->genericRespond(null, "No se encuentran permisos eliminados", 500);
		}
		
    }
	public function show($id_permiso = null)
    {
        if ($id_permiso == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}else {
			$permiso = $this->permisoModel->find($id_permiso);
			if(!$permiso){
				return $this->genericRespond(null, "El ID no existe", 500);
			}else {
				return $this->genericRespond($permiso, "Success", 200);
			}			
		}		
    }
	public function showEstado($estado = null)
    {
        if ($estado == null) {
			return $this->genericRespond(null, "Debe proporcionar un valor", 500);
		}else {
			$permisos = $this->permisoModel->where('estado', $estado)->findAll();
			if(!$permisos){
				return $this->genericRespond(null, "No hay roles con este estado", 500);
			}else {
				return $this->genericRespond($permisos, "Success", 200);
			}			
		}		
    }
    public function create()
	{
		$form = $this->request->getJSON(true);
		$datos = array (
			'nombre_permiso' => $form['nombre_permiso'],
			'descripcion' => $form['descripcion'],
			'estado' => 'Activo',
		);
		if ($this->permisoModel->save($datos)===false){			
			return $this->genericRespond(null, $this->permisoModel->errors(), 500);
		}else {
			return $this->genericRespond(null, 'Success', 200);
		}  
	}	
	public function update($id_permiso = null)
	{
		$form = $this->request->getJSON(true);
		if (empty($form)){
			return $this->genericRespond(null, "Nada que actualizar", 500);
		}
		$permiso = $this->permisoModel->find($id_permiso);
		if($permiso==null){
			return $this->genericRespond(null, "No existe un permiso con el ID", 500);
		}else{
			if($this->permisoModel->update($id_permiso,$form)===false){
				return $this->genericRespond(null, $this->permisoModel->errors(), 500);
			}else{
				return $this->genericRespond(null, 'Success', 200);
			}
		}
	}	
	public function borrar($id_permiso = null)
	{
		if ($id_permiso == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}else {
			$permiso = $this->permisoModel->find($id_permiso);
			if ($permiso == null){
				return $this->genericRespond(null, "El ID no existe", 500);
			}else{
				$this->permisoModel->update($id_permiso,['delete'=>1]);
				$this->permisoModel->update($id_permiso,['estado'=>'Inactivo']);
				if($this->permisoModel->errors()){
					return $this->genericRespond(null, $this->permisoModel->errors(), 500);
				}else{
					return $this->genericRespond(null, 'Success', 200);
				} 
			}
						
		}	
	}
	public function reingresar($id_permiso = null)
	{
		if ($id_permiso == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}else {
			$permiso = $this->permisoModel->find($id_permiso);
			if ($permiso == null){
				return $this->genericRespond(null, "El ID no existe", 500);
			}else{
				$this->permisoModel->update($id_permiso,['delete'=>0]);
				$this->permisoModel->update($id_permiso,['estado'=>'Activo']);
				if($this->permisoModel->errors()){
					return $this->genericRespond(null, $this->permisoModel->errors(), 500);
				}else{
					return $this->genericRespond(null, 'Success', 200);
				} 
			}
						
		}	
	}
	public function delete($id_permiso = null)
	{
		if ($id_permiso == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}
		$permiso = $this->permisoModel->find($id_permiso);
		if ($permiso == null){
			return $this->genericRespond(null, "El ID no existe", 500);
		}
		$roles = $this->permisorolModel->where('id_permiso', $id_permiso)->findALl();
		if($roles){
			return $this->genericRespond(null, "Este rol tiene asignado permisos", 500);
		}
		$this->permisoModel->delete($id_permiso);
		if($this->permisoModel->errors()){
			return $this->genericRespond(null, $this->permisoModel->errors(), 500);
		}else{
			return $this->genericRespond(null, 'Success', 200);
		}		
	}
	public function permisoRol ($id_permiso = null)
	{
		if ($id_permiso == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}
		$permiso = $this->permisoModel->find($id_permiso);
		if ($permiso == null){
			return $this->genericRespond(null, "No existe un permiso con el ID", 500);
		}
		$rolesPermiso = $this->permisorolModel->where('id_permiso', $id_permiso)->where('delete', 0)->findAll();
		$roles = array();
		foreach($rolesPermiso as $row){
			$dato = $this->rolModel->find($row['id_rol']);
			array_push($roles, $dato);
		}
		return $this->genericRespond($roles, 'Success', 200);
	}    
}