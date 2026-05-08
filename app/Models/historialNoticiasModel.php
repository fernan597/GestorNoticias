<?php
namespace App\Models;

use CodeIgniter\Model;

class HistorialNoticiasModel extends Model
{
    protected $table      = 'historial_noticias';

    protected $returnType     = 'array';

    protected $allowedFields = ['id_usuario' , 'id_noticia' ,'estado_anterior', 'estado_nuevo'];

   public function insertarNoticia($id_user,$id_noticia,$estadoAnt, $estadoNuevo){
        $noticia = [
            'id_usuario' => $id_user,
            'id_noticia' => $id_noticia,
            'estado_anterior' => $estadoAnt,
            'estado_nuevo' => $estadoNuevo,
        ];
        
        $this->insert($noticia);
   }

   public function mostrarHistorial($id_noticia){
          return $this->select('historial_noticias.*, usuarios.nombre , ')
               ->join('usuarios', 'usuarios.id_usuario = historial_noticias.id_usuario')
               ->where('id_noticia', $id_noticia)
               ->findAll();
          

        
   }
}