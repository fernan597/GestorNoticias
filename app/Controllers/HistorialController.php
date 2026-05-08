<?php

namespace App\Controllers;
use App\Models\historialNoticiasModel;
use App\Models\usuarioModel;

class HistorialController extends BaseController
{
    private $historial ;

    public function __construct(){
        $this->historial = new historialNoticiasModel();
    }

    public function mostrarHistorial($id){
        

        $resultado = $this->historial->mostrarHistorial($id);

        
        $data = ['historial' => $resultado];

        

        return view('historial_modal', $data);
    }
    
}
