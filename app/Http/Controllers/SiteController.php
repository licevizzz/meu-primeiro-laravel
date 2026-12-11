<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $name= 'Alice';
        $hobbes= ['Ler', 'Jogar', 'Dormir', 'Andar de Patins', 'Passear com meu cachorro e meu namorado'];

        return view('home' , [
            'name' => $name,
            'hobbes' => $hobbes
        ]);
    }
}

