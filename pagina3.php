<?php

    $codigoPostagem = $_POST["codigoPostagem"];

    $url = "https://jsonplaceholder.typicode.com/posts/$codigoPostagem";

    $curl = curl_init($url);

    //Configuração do cURL
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "DELETE");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

    $resposta = curl_exec($curl);

    if(curl_errno($curl))
    {
        echo "Falha na requisição: ".curl_errno($curl);
    }
    else
    {
        echo "Postagem $codigoPostagem removida com sucesso!";
    }

    curl_close($curl);