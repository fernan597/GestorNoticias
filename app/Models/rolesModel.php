<?php
namespace App\Models;

use CodeIgniter\Model;

class RolesModel extends Model
{
    protected $table = 'usuario_roles';

    protected $returnType  = 'array';

    protected $allowedFields = ['id_usuario','id_rol'];

    public function insertar($idUser, $idRol){
        $dato = [
            'id_usuario'=>$idUser,
            'id_rol' => $idRol,
        ];
        $this->insert($dato);
    }

    public function traerRoles($idUser){
        return $this->where('id_usuario', $idUser)->findAll();
    }
}