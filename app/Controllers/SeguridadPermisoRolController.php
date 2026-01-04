<?php

namespace App\Controllers;
use CodeIgniter\RESTful\ResourceController;
use App\Models\SeguridadRolModel;
use App\Models\SeguridadPermisoModel;
use App\Models\SeguridadPermisoRolModel;
use Config\Database;

class SeguridadPermisoRolController extends ResourceController
{    
    protected $rolModel;
	protected $permisorolModel;
	protected $permisoModel;
	protected $format = 'json';
	
	public function __construct()
    {        
        $this->rolModel = new SeguridadRolModel($db);
		$this->permisorolModel = new SeguridadPermisoRolModel($db);	
		$this->permisoModel = new SeguridadPermisoModel($db);		
    }
	public function index()
    {
        $permisosRol = $this->permisorolModel->findAll();
		if($permisosRol != null){
			return $this->genericRespond($permisosRol, "Success", 200);
		}else{
			return $this->genericRespond(null, "No se encuentran permisos", 500);
		}
		
    }	
	
	public function show($id = null)
    {
        if ($id == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}else {
			$permisoRol = $this->permisorolModel->find($id);
			if(!$permisoRol){
				return $this->genericRespond(null, "El ID no existe", 500);
			}else {
				return $this->genericRespond($permisoRol, "Success", 200);
			}			
		}		
    }
		
	public function create()
	{
		$form = $this->request->getJSON(true);
		$id_rol = $form['id_rol'];
		$id_permiso = $form['id_permiso'];
		if($id_rol == null || $id_permiso == null){
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}
		$rol = $this->rolModel->find($id_rol);
		$permiso = $this->permisoModel->find($id_permiso);
			
		if($rol==null || $permiso == null){
			return $this->genericRespond(null, "Uno de los ID proporcionados no existe", 500);
		}
		$datos = array (
			'id_permiso' => $id_permiso,
			'id_rol' => $id_rol,
		);
		$rolPermiso = $this->permisorolModel->where('id_rol', $id_rol)->where('id_permiso', $id_permiso)->findAll();
		if($rolPermiso){
			return $this->genericRespond(null, "El permiso ha sido asignado a este rol", 500);
		}
		if ($this->permisorolModel->save($datos)===false){			
			return $this->genericRespond(null, $this->permisorolModel->errors(), 500);
		}else {
			return $this->genericRespond(null, 'Success', 200);
		}     
	}
	public function update($id = null)
	{
		$form = $this->request->getJSON(true);
		if (empty($form)){
			return $this->genericRespond(null, "Nada que actualizar", 500);
		}
		$permisorol = $this->permisorolModel->find($id);
		if($permisorol==null){
			return $this->genericRespond(null, "Debe proporcionar un ID valido", 500);
		}else{
			if($this->permisorolModel->update($id,$form)===false){
				return $this->genericRespond(null, $this->permisorolModel->errors(), 500);
			}else{
				return $this->genericRespond(null, 'Success', 200);
			}
		}
		
		      
	}
	
	public function delete($id = null)
	{
		if ($id == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}else {
			$permisoRol = $this->permisorolModel->find($id);
			if ($permisoRol == null){
				return $this->genericRespond(null, "El ID no existe", 500);
			}else{
				$this->permisorolModel->delete($id);
				if($this->permisorolModel->errors()){
					return $this->genericRespond(null, $this->permisorolModel->errors(), 500);
				}else{
					return $this->genericRespond(null, 'Success', 200);
				} 
			}
						
		}	
	}    
}