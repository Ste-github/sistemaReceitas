<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class registroController extends Controller
{
    public function paginaInicial(){
        return view('paginas.index');
    }//fim da paginaInicial 


    public function cad(){
        return view('paginas.cadastrar');
    }// fim do metodo que direicona para a pagina cadastrar 



}// fim da classe 






?>