<?php

namespace App\Controllers;
use CodeIgniter\RESTful\ResourceController;
use App\Models\SeguridadRolModel;
use App\Models\SeguridadUsuarioModel;
use App\Models\SeguridadRolUsuarioModel;
use Config\Database;

class SeguridadRolUsuarioController extends ResourceController
{    
    protected $rolModel;
	protected $rolUsuarioModel;
	protected $usuarioModel;
	protected $format = 'json';
	
	public function __construct()
    {        
        $this->rolModel = new SeguridadRolModel($db);
		$this->rolUsuarioModel = new SeguridadRolUsuarioModel($db);	
		$this->usuarioModel = new SeguridadUsuarioModel($db);		
    }
	public function index()
    {
        $usuariosRol = $this->rolUsuarioModel->findAll();
		if($usuariosRol != null){
			return $this->genericRespond($usuariosRol, "Success", 200);
		}else{
			return $this->genericRespond(null, "No se encuentran permisos", 500);
		}
		
    }		
	public function show($id = null)
    {
        if ($id == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}
		$usuarioRol = $this->rolUsuarioModel->find($id);
		if(!$usuarioRol){
			return $this->genericRespond(null, "El ID no existe", 500);
		}else {
			return $this->genericRespond($usuarioRol, "Success", 200);
		}			
				
    }
		
	public function create()
	{
		$form = $this->request->getJSON(true);
		if (empty($form)){
			return $this->genericRespond(null, "Nada que insertar", 500);
		}
		$id_rol = $form['id_rol'];
		$id_usuario = $form['id_usuario'];
		if($id_rol == null || $id_usuario == null){
			return $this->genericRespond(null, "Debe proporcionar un ID valido", 500);
		}
		$rol = $this->rolModel->find($id_rol);
		$usuario = $this->usuarioModel->find($id_usuario);
		if($rol==null || $usuario == null){
			return $this->genericRespond(null, "Uno de los ID proporcionados no existe", 500);
		}
		$datos = array (
			'id_rol' => $id_rol,
			'id_usuario' => $id_usuario,
		);
		$rolUsuario = $this->rolUsuarioModel->where('id_rol', $id_rol)->where('id_usuario', $id_usuario)->findAll();
		if($rolUsuario){
			return $this->genericRespond(null, "El rol ha sido asignado a este usuario", 500);
		}
		if ($this->rolUsuarioModel->save($datos)===false){			
			return $this->genericRespond(null, $this->rolUsuarioModel->errors(), 500);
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
		$usuarioRol = $this->rolUsuarioModel->find($id);
		if($usuarioRol==null){
			return $this->genericRespond(null, "Debe proporcionar un ID valido", 500);
		}else{
			if($this->rolUsuarioModel->update($id,$form)===false){
				return $this->genericRespond(null, $this->rolUsuarioModel->errors(), 500);
			}else{
				return $this->genericRespond(null, 'Success', 200);
			}
		}    
	}	
	public function delete($id = null)
	{
		if ($id == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}
		$usuarioRol = $this->rolUsuarioModel->find($id);
		if ($usuarioRol == null){
			return $this->genericRespond(null, "El ID no existe", 500);
		}
		$this->rolUsuarioModel->delete($id);
		if($this->rolUsuarioModel->errors()){
			return $this->genericRespond(null, $this->rolUsuarioModel->errors(), 500);
		}else{
			return $this->genericRespond(null, 'Success', 200);
		}	
	}    
}