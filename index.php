<?php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require "config.php";

$rota = $_GET["rota"] ?? "teste";

function listarAnimais($con){
    $stmt = $con->query("SELECT * FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarPorEspecie($con){
    $stmt = $con->query("SELECT especie FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarRacas($con){
    $stmt = $con->query("SELECT racas FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularIdadeMedia($con){
    $stmt = $con->query("SELECT AVG(idade) AS idade_media FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}


function listarServicos($con){
    $stmt = $con->query("SELECT * FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarServicosPorCategoria($con){
    $categoria = $_GET["categoria"] ?? "";

    $stmt = $con->prepare("SELECT * FROM Servicos WHERE categoria = ?");
    $stmt->execute([$categoria]);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularMediaPreco($con){
    $stmt = $con->query("SELECT AVG(preco) AS preco_medio FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarServicoMaisCaro($con){
    $stmt = $con->query("SELECT * FROM Servicos ORDER BY preco DESC LIMIT 1");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}


function teste(){
    echo json_encode(["mensagem" => "Escolha uma rota válida."]);
}

switch($rota){

    case "animais":
        listarAnimais($con);
        break;

    case "especie":
        listarPorEspecie($con);
        break;

    case "raca":
        listarRacas($con);
        break;

    case "calcular":
        calcularIdadeMedia($con);
        break;

    case "servicos":
        listarServicos($con);
        break;

    case "servicos/categoria":
        listarServicosPorCategoria($con);
        break;

    case "servicos/media-preco":
        calcularMediaPreco($con);
        break;

    case "servicos/mais-caro":
        listarServicoMaisCaro($con);
        break;

    default:
        teste();
        break;
}

?>