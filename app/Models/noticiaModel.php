<?php
namespace App\Models;

use CodeIgniter\Model;

class NoticiaModel extends Model
{
    protected $table      = 'noticias';
    protected $primaryKey = 'id_noticia';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';

    protected $allowedFields = ['titulo', 'descripcion', 'imagen', 'id_estado', 'id_usuario', 'fechaPublicada', 'fechaExpirada','comentario_validador'];

    //obtiene noticia segun su id
    public function obtenerNoticia($id){
        return $this->where('id_noticia', $id)->first();
    }

    //actualiza noticia segun su id
    public function actualizarNoticia($noticia, $id_noticia){
        $this->update($id_noticia, $noticia);
    }

    //muestra las noticias segun su id
    public function obtenerNoticiasID($id_user){
        return $this->where('id_usuario',$id_user)->where('id_estado !=', 5)->findAll();
    }

    //actualiza los estados
    public function actualizarEstado($id_noticia, $estado){
        $this->update($id_noticia, $estado);
    }

    //agrega fecha de publicacion a la noticia
    public function fechaPublicacion($id_noticia){
    $noticia = $this->find($id_noticia);
    $existe = $this->where('titulo', $noticia['titulo'])->where('id_noticia !=', $id_noticia)->where('id_estado', 4)->first();
        if ($existe) {
            return false;
        }
        $fecha = date('Y-m-d');
        $fechaExp = date('Y-m-d', strtotime($fecha . ' + 7 days'));
        $data = ['fechaPublicada' => $fecha,
                        'fechaExpirada'  => $fechaExp
                        ];
        $this->update($id_noticia, $data);
    }

    

        public function verificarExpiracion()
        {
            $hoy = date('Y-m-d');
            $estadoPublicado = 4; // ID del estado Publicado
            $estadoExpirado = 5;  // ID del estado Expirado 

            // 1. Buscamos todas las noticias que deben expirar hoy
            $vencidas = $this->where('id_estado', $estadoPublicado)
                            ->where('fechaExpirada <', $hoy)
                            ->where('fechaExpirada IS NOT NULL')
                            ->findAll();

            if (!empty($vencidas)) {
                // Necesitamos tu modelo de historial para registrar el cambio
                $historialModel = new \App\Models\HistorialNoticiasModel();

                foreach ($vencidas as $noticia) {
                    // 2. Efectuamos el cambio de estado en la noticia
                    $this->update($noticia['id_noticia'], ['id_estado' => $estadoExpirado]);

                    // 3. Efectuamos el registro en el historial en este preciso momento
                    // Usamos los datos de la noticia que acabamos de obtener
                    $historialModel->insertarNoticia(
                        $noticia['id_usuario'], 
                        $noticia['id_noticia'], 
                        $estadoPublicado, 
                        $estadoExpirado
                    );
                }
            }
        }

}