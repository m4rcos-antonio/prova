<?php

function conexaoBD(){
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $banco = "banco jogo";

    $con = mysqli_connect($servidor, $usuario, $senha, $banco);
    if($con) {
        return $con;
    }

    else{
        echo "Erro ao conectar o banco";
        return null;
    }
}


function InserirJogos($Nome, $PrecoOriginal, $PrecoPromocional){
    $con = conexaoBD();

    if ($con){
        $sql = "INSERT INTO jogos (Nome, PrecoOriginal, PrecoPromocional) VALUES ('$Nome', '$PrecoOriginal', '$PrecoPromocional')";
        mysqli_query($con, $sql);
    }
}

function retornarjogos(){
    $con = conexaoBD();

    if ($con){
        $sql = "SELECT FROM jogos";
        $resultado = mysqli_query($con, $sql);
        return $resultado;
    }
}


?>