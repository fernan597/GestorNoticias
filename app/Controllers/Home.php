<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $db = \Config\Database::connect();

        $query = $db->query("SELECT * FROM roles");
        $resultado = $query->getResult();
        $data = [
            'roles' => $resultado
        ];
        return view('welcome_message', $data);
    }
}
