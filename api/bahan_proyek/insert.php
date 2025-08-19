<?php

header('Content-Type: application/json');
    include("helper.php");

if($_SERVER["REQUEST_METHOD"]=='POST'){
    include("../../connect.php");

    $data = json_decode(file_get_contents("php://input"));
    //die(var_dump($data));

    $name = $data->name;
    $tools = $data->tools;
    $bahasa_pemrograman = $data->bahasa_pemrograman;

    if($name == "" || $tools == "" || $bahasa_pemrograman == ""){
        $array_api = response_json(400, 'isi data terlebih dahul');
    } 
    else{
        $insert = $connect->query("INSERT INTO bahan_proyek (name, tools, bahasa_pemrograman) VALUES ('$name', '$tools', '$bahasa_pemrograman')");

        $array_api = response_json(200, 'berhasil menambahkan data');
    }
}
else{
    $array_api = response_json(400, 'gagal menambahkan data');
}
echo json_encode($array_api);


?>