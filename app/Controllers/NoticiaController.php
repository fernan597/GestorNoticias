<?php

namespace App\Controllers;

use App\Models\noticiaModel;
use App\Models\rolesModel;
use App\Models\historialNoticiasModel;

class NoticiaController extends BaseController
{
    private $noticiaModel;

    public function __construct(){
        $this->noticiaModel = new noticiaModel();
    }

    public function mostrarTodas(){
        
        $this->noticiaModel->verificarExpiracion();

        $rolesmodel = new rolesModel();

        $resultadoRoles = $rolesmodel->traerRoles($this->session->id_usuario);

        $resultadoNoticias = $this->noticiaModel->obtenerNoticiasID($this->session->id_usuario);
        
        

        foreach($resultadoNoticias as $noticias){
         
            foreach($resultadoRoles as $roles){
                if($roles['id_rol'] == 1 ){
                    if( $noticias['id_estado'] != 2  ){
                     $resultado[] = $noticias;    
                    }
                }elseif(($roles['id_rol'] == 2)){
                    $rolValidador = true;
                  
                }
            }
        }
        
        //En el caso de que no tenga noticias, verifica si es validador 
        if(empty($resultadoNoticias)){
            foreach($resultadoRoles as $roles){
                if(($roles['id_rol'] == 2)){
                    $rolValidador = true;
                }
            }
        }

        if(isset($resultado)) $data['noticias'] =  $resultado;
        if(isset($rolValidador)) $data['validador'] = true;
        if(isset($data)) return view('inicio', $data);
        
        return view('inicio');
    }

    public function crearNoticia(){
        return view('crear_noticia');
    }

    public function guardarNoticia(){

        $historial = new historialNoticiasModel();

        $titulo = $_POST['titulo'];
        $descripcion = trim($_POST['descripcion']);
        //controles en la imagen que cumpla con el formato y el tamaño
        if(isset($_FILES['imagen']) && $_FILES['imagen']['name'] != ''){

            $nombreImagen = $_FILES['imagen']['name'];
            $partes = explode('.', $nombreImagen);
            $formato = strtolower(end($partes));
            if($formato == 'jpg' || $formato == 'png'){
                $tamanoArchivo = $_FILES['imagen']['size']; // en bytes
                $tamañoMax = 2000000;
                if($tamanoArchivo <= $tamañoMax){
                    $imagenNameTemp = $_FILES['imagen']['tmp_name'];
                    $newName = 'imagen_'.time().'.'.$formato;
                    $destPath = 'assets/' . $newName;
                    $publicPath = 'assets/' . $newName;
                    if(move_uploaded_file($imagenNameTemp, $destPath)){
                          $imagen = $publicPath;            
                     }
                }else{
                    $error = 'No cumple con el tamaño permitido';
                    return view('crear_noticia', ['error'=> $error]);
                }
            }else{
                    $error = 'No cumple con los formatos permitidos';
                    return view('crear_noticia', ['error'=> $error]);
            }
        }else{
            $imagen = '';
        } 
        

        $noticia = [
            'titulo' => $titulo,
            'descripcion' =>$descripcion,
            'imagen' => $imagen,
            'id_usuario' => $this->session->id_usuario,
            'id_estado' => 1,
        ];
        
        
        $this->noticiaModel->insert($noticia);

        //obteniendo el ID de la insercion 
        $ultID = $this->noticiaModel->getInsertID();
        
        //insertar en la tabla historial la noticia!!!
        $historial->insertarNoticia($this->session->id_usuario,$ultID,0, 1);

        return redirect()->route('inicio');
    }

    public function editarNoticia($id){
        $resultado = $this->noticiaModel->obtenerNoticia($id);
        $data = ['noticia' => $resultado];

        return view('editar_noticia', $data);
    }

    public function updateNoticia(){
        $historial = new historialNoticiasModel();

        $titulo = $_POST['titulo'];
        $descripcion = $_POST['descripcion'];
        
        

        if(isset($_FILES['imagen']) && $_FILES['imagen']['name'] != ''){

            $nombreImagen = $_FILES['imagen']['name'];
            $partes = explode('.', $nombreImagen);
            $formato = strtolower(end($partes));
            if($formato == 'jpg' || $formato == 'png'){
                $tamanoArchivo = $_FILES['imagen']['size']; // en bytes
                $tamañoMax = 2000000;
                if($tamanoArchivo <= $tamañoMax){
                    $imagenNameTemp = $_FILES['imagen']['tmp_name'];
                    $newName = 'imagen_'.time().'.'.$formato;
                    $destPath = 'assets/' . $newName;
                    $publicPath = 'assets/' . $newName;
                    if(move_uploaded_file($imagenNameTemp, $destPath)){
                          $imagen = $publicPath;            
                     }
                }else{
                    $resultado = $this->noticiaModel->obtenerNoticia($_POST['id']);
                    $data = ['noticia' => $resultado];
                    $data['error']  = 'No cumple con el tamaño permitido';
                    return view('editar_noticia',$data);
                }
            }else{
                $resultado = $this->noticiaModel->obtenerNoticia($_POST['id']);
                    $data = ['noticia' => $resultado];
                    $data['error'] = 'No cumple con los formatos permitidos';
                    return view('editar_noticia', $data);
            }
        }else{
            if(isset($_POST['imagen_actual']) != ''){
            $imagen = $_POST['imagen_actual'];
        }else{
             $imagen = '';
        }
           
        } 
        
        $estado = $_POST['estado_noticia'];
        $id_not = $_POST['id'];
        $estadoAnterior = $_POST['id_estado'];

        $noticia = [
            'titulo' => $titulo,
            'descripcion' => $descripcion,
            'imagen' => $imagen,
            'id_estado' => $estado,
            'comentario_validador' => null,
        ];
        
        
        //insertar en tabla historial el cambia de estados de la noticia
        $historial->insertarNoticia($this->session->id_usuario, $id_not, $estadoAnterior, $estado);


        $this->noticiaModel->actualizarNoticia($noticia,$id_not);
        return redirect()->route('inicio');
    }

    public function cambiarEstado(){
        $id_not = $_POST['id'];
        

        $estado = ['id_estado' => $id_estado];

        $this->noticiaModel->actualizarEstado($id_not, $estado);
        return redirect()->route('inicio');
    }

    public function mostrarValidaciones(){
        $rolesmodel = new rolesModel();

        $resultadoRoles = $rolesmodel->traerRoles($this->session->id_usuario);

        $resultadoNoticias = $this->noticiaModel->findAll();

        foreach($resultadoNoticias as $noticias){
            foreach($resultadoRoles as $roles){
              if(($roles['id_rol'] == 2)){
                    if( $noticias['id_estado'] == 2  ){
                        if($noticias['id_usuario'] != $this->session->id_usuario){
                            $resultado[] = $noticias;
                        }    
                    }  
                }
            }
        }
        
        if(isset($resultado)) $data['noticias'] =  $resultado;
        
        if(isset($data)) return view('/validar_noticia', $data);

        return view('/validar_noticia');
    }

    public function validarNoticia(){

        $historial = new historialNoticiasModel();
        $id_not = $_POST['id'];
        
        if(isset($_POST['validar'])) $id_estado = $_POST['validar'];
        if(isset($_POST['correccion'])) $id_estado = $_POST['correccion'];


        
       
        //si publica actualiza fecha en publicacion
        if($id_estado == '4') {
            
        $resultado = $this->noticiaModel->fechaPublicacion($id_not);
         $estado = ['id_estado' => $id_estado];

        }
        if(isset($resultado)){
            if(!$resultado){
            return redirect()->to('/validar_noticia')->with('error', 'Ya existe una noticia con ese título');;
            }
            
        }

        if($id_estado == '3'){
            if(isset($_POST['comentario']) && $_POST['comentario'] != ''){
            $comentario = $_POST['comentario'];
             $estado = ['id_estado' => $id_estado,
                        'comentario_validador' => $comentario,           
             ];
            }else{
                return redirect()->to('/validar_noticia')->with('error', 'Por favor escriba lo que tiene que corregir el editor');;
            }
        }

        $this->noticiaModel->actualizarEstado($id_not, $estado);

        //insertar en la tabla historial el cambio de estado 
        $historial->insertarNoticia($this->session->id_usuario, $id_not, 2, $id_estado);

        //return redirect()->route('/validar_noticia'); //arreglar esto
        return redirect()->to('/validar_noticia');
    }
}
   
