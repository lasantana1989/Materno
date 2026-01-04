<?php

namespace App\Controllers;
use CodeIgniter\RESTful\ResourceController;
use App\Models\SeguridadRolModel;
use App\Models\SeguridadRolUsuarioModel;
use App\Models\SeguridadUsuarioModel;
use App\Models\SeguridadPermisoModel;
use App\Models\SeguridadPermisoRolModel;
use App\Controllers\SeguridadPerfilController;
use Config\Database;

class SeguridadUsuarioController extends ResourceController
{    
    protected $rolModel;
	protected $rolUsuarioModel;
	protected $usuarioModel;
	protected $permisorolModel;
	protected $permisoModel;
	protected $perfilController;
	protected $format = 'json';
	
	public function __construct()
    {        
        $this->rolModel = new SeguridadRolModel($db);	
		$this->rolUsuarioModel = new SeguridadRolUsuarioModel($db);	
		$this->usuarioModel = new SeguridadUsuarioModel($db);	
		$this->permisorolModel = new SeguridadPermisoRolModel($db);	
		$this->permisoModel = new SeguridadPermisoModel($db);
		$this->perfilController = new SeguridadPerfilController();
    }
	public function index()
    {
        $usuarios = $this->usuarioModel->where('delete', 0)->findAll();
		if($usuarios != null){
			return $this->genericRespond($usuarios, "Success", 200);
		}else{
			return $this->genericRespond(null, "No se encuentran usuarios", 500);
		}
		
    }	
	public function eliminados()
    {
        $usuarios = $this->usuarioModel->where('delete', 1)->findAll();
		if($usuarios != null){
			return $this->genericRespond($usuarios, "Success", 200);
		}else{
			return $this->genericRespond(null, "No se encuentran usuarios", 500);
		}
		
    }
	public function show($id_usuario = null)
    {
        if ($id_usuario == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}else {
			$usuario = $this->usuarioModel->find($id_usuario);
			if(!$usuario){
				return $this->genericRespond(null, "El ID no existe", 500);
			}else {
				return $this->genericRespond($usuario, "Success", 200);
			}			
		}		
    }
	public function showCI($ci = null)
    {
        if ($ci == null) {
			return $this->genericRespond(null, "Debe proporcionar un CI", 500);
		}else {
			$usuario = $this->usuarioModel->where('ci', $ci)->findAll();
			if(!$usuario){
				return $this->genericRespond(null, "No hay roles con este estado", 500);
			}else {
				return $this->genericRespond($usuario, "Success", 200);
			}			
		}		
    }
    public function create()
	{
		$form = $this->request->getJSON(true);
		if (empty($form)){
			return $this->genericRespond(null, "Nada que insertar", 500);
		}
		//$hash = password_hash($form['password'], PASSWORD_DEFAULT);
		$datos = array (
			'nombre_apellidos' => $form['nombre_apellidos'],
			'ci' => $form['ci'],
			'email' => $form['email'],
			'usuario' => $form['usuario'],
			//'password' => $hash,
			'password' => $form['password'],
		);
		if ($this->usuarioModel->save($datos)===false){			
			return $this->genericRespond(null, $this->usuarioModel->errors(), 500);
		}else {
			return $this->genericRespond(null, 'Success', 200);
		}  
	}	
	public function update($id_usuario = null)
	{
		$form = $this->request->getJSON(true);
		if (empty($form)){
			return $this->genericRespond(null, "Nada que actualizar", 500);
		}
		$usuario = $this->usuarioModel->find($id_usuario);
		if($usuario==null){
			return $this->genericRespond(null, "No existe un usuario con el ID", 500);
		}
		/*if($form['password']){
			$hash = password_hash($form['password'], PASSWORD_DEFAULT);
			$form['password'] = $hash;			
		}*/
		if($this->usuarioModel->update($id_usuario,$form)===false){
			return $this->genericRespond(null, $this->usuarioModel->errors(), 500);
		}else{
			return $this->genericRespond(null, 'Success', 200);
		}
		
	}	
	public function borrar($id_usuario = null)
	{
		if ($id_usuario == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}
		$usuario = $this->usuarioModel->find($id_usuario);
		if ($usuario == null){
			return $this->genericRespond(null, "El ID no existe", 500);
		}
		$this->usuarioModel->update($id_usuario,['delete'=>1]);			
		if($this->usuarioModel->errors()){
			return $this->genericRespond(null, $this->usuarioModel->errors(), 500);
		}else{
			return $this->genericRespond(null, 'Success', 200);
		} 			
	}
	public function reingresar($id_usuario = null)
	{
		if ($id_usuario == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}
		$usuario = $this->usuarioModel->find($id_usuario);
		if ($usuario == null){
			return $this->genericRespond(null, "El ID no existe", 500);
		}
		$this->usuarioModel->update($id_usuario,['delete'=>0]);			
		if($this->usuarioModel->errors()){
			return $this->genericRespond(null, $this->usuarioModel->errors(), 500);
		}else{
			return $this->genericRespond(null, 'Success', 200);
		}	
	}
	public function delete($id_usuario = null)
	{
		if ($id_usuario == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}
		$usuario = $this->usuarioModel->find($id_usuario);
		if ($usuario == null){
			return $this->genericRespond(null, "El ID no existe", 500);
		}
		/*$roles = $this->permisorolModel->where('id_permiso', $id_usuario)->findALl();
		if($roles){
			return $this->genericRespond(null, "Este rol tiene asignado permisos", 500);
		}*/
		$this->usuarioModel->delete($id_usuario);
		if($this->usuarioModel->errors()){
			return $this->genericRespond(null, $this->usuarioModel->errors(), 500);
		}else{
			return $this->genericRespond(null, 'Success', 200);
		}		
	}
	public function usuarioRol ($id_usuario = null)
	{
		if ($id_usuario == null) {
			return $this->genericRespond(null, "Debe proporcionar un ID", 500);
		}
		$usuario = $this->usuarioModel->find($id_usuario);
		if ($usuario == null){
			return $this->genericRespond(null, "No existe un usuario con el ID", 500);
		}
		$rolesUsuario = $this->rolUsuarioModel->where('id_usuario', $id_usuario)->where('delete', 0)->findAll();
		$roles = array();
		foreach($rolesUsuario as $row){
			$dato = $this->rolModel->find($row['id_rol']);
			array_push($roles, $dato);
		}
		return $this->genericRespond($roles, 'Success', 200);
	}	
	public function login ()
	{
		$form = $this->request->getJSON(true);
		if (empty($form)){
			return $this->genericRespond(null, "Debe propiciar datos validos", 500);
		}
		$usuario = $form['usuario'];
		$password = $form['password'];
		if ($usuario == null || $password == null){
			return $this->genericRespond(null, "Debe entrar un usuario y una contraseña", 500);
		}
		$user = $this->usuarioModel->where('usuario', $usuario)->where('delete',0)->first();
		if ($user == null){
			return $this->genericRespond(null, "El usuario no existe", 500);
		}
		$userLogin = $this->perfilController->login($user,$password);		
		if ($userLogin != null){			
			return $this->genericRespond($userLogin, 'Success', 200);
		}else{
			return $this->genericRespond(null, "La contraseña es incorrecta", 500);
		}
	}
	public function logout ()
	{
		$this->perfilController->logout();
		return $this->genericRespond(null, 'Success', 200);
	} 
	  
}