<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS, GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

$dataFile = "data.json";

// Funzione per leggere i dati dal file JSON
function readData() {
    global $dataFile;
    if (!file_exists($dataFile)) {
        return [];
    }
    $json = file_get_contents($dataFile);
    return json_decode($json, true);
}

// Funzione per scrivere i dati nel file JSON
function writeData($data) {
    global $dataFile;
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
}

// Gestione delle richieste
$method = $_SERVER["REQUEST_METHOD"];
$contentType = $_SERVER["CONTENT_TYPE"] ?? "application/json";
$acceptType = $_SERVER["HTTP_ACCEPT"] ?? "application/json";

$data = readData();

if ($method === "GET") {
    // Restituisce tutti i dati
    echo json_encode($data);
} elseif ($method === "POST") {
    // Aggiunge un nuovo elemento
    $body = file_get_contents("php://input");
    $input = json_decode($body, true);
    $input["id"] = count($data) + 1; // Aggiunge un ID automatico
    $data[] = $input;
    writeData($data);
    echo json_encode(["message" => "Elemento creato", "data" => $input]);
} elseif ($method === "PUT") {
    // Aggiorna un elemento esistente
    $body = file_get_contents("php://input");
    $input = json_decode($body, true);
    foreach ($data as &$item) {
        if ($item["id"] == $input["id"]) {
            $item = array_merge($item, $input);
            writeData($data);
            echo json_encode(["message" => "Elemento aggiornato", "data" => $item]);
            exit;
        }
    }
    echo json_encode(["message" => "Elemento non trovato"]);
} elseif ($method === "DELETE") {
    // Elimina un elemento
    $body = file_get_contents("php://input");
    $input = json_decode($body, true);
    $data = array_filter($data, function ($item) use ($input) {
        return $item["id"] != $input["id"];
    });
    writeData($data);
    echo json_encode(["message" => "Elemento eliminato"]);
} else {
    echo json_encode(["message" => "Metodo non supportato"]);
}
?>