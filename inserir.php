<?php
require "funcoesDB.php";

if (isset($_POST ['nome'])&&
    isset($_POST ['precoOriginal'])&&
    isset($_POST ['precoPromocional'])){
        
        $Nome = $_POST['nome'];
        $PrecoOriginal = $_POST['precoOriginal'];
        $PrecoPromocional = $_POST['precoPromocional'];

        InserirJogos($Nome, $PrecoOriginal, $PrecoPromocional);

        echo "Produto Cadastrado Com Sucesso";
    }
else{
    echo "Preencha Todos os Campos";
}

?>