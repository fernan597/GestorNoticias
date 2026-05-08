<?php
namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table      = 'usuarios';
    protected $primaryKey = 'id_usuario';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';

    protected $allowedFields = ['nombre', 'email', 'contraseña'];
    
    public function findID($email){
        return $this->select('id_usuario')->where('email', $email)->first();
    }

    public function obtenerNombre($id){
        return $this->select('nombre')->where('id_usuario', $id);
    }
}