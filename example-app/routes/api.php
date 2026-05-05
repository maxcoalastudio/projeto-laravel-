<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return dd('Hello World');//é como se fosse um vardump esse dd, mostrando a saida, caminho do arquivo e linha do arquivo
});
?>
