<?php

    $url = "https://jsonplaceholder.typicode.com/posts";

    $titulo = $_POST["titulo"];
    $corpo = $_POST["corpo"];
    $idUsuario = $_POST["idUsuario"];

    $dadosEnvio = [
        "title" => $titulo,
        "body" => $corpo,
        "userId" => $idUsuario
    ];

    $curl = curl_init($url);

    //Configuração do cURL
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($dadosEnvio, true));
    curl_setopt($curl, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

    $resposta = curl_exec($curl);

    $dadosRetorno = json_decode($resposta, true);

    curl_close($curl);

    echo "<h3>Retorno da api</h3>";
    echo "Título: ".$dadosRetorno["title"]."<br>";
    echo "Postagem: ".$dadosRetorno["body"]."<br>";
    echo "ID do usuário: ".$dadosRetorno["userId"]."<br>";
    echo "ID: ".$dadosRetorno["id"]."<br>";
