<?php
header('Content-Type: application/json');
include("helper.php");

if($_SERVER['REQUEST_METHOD'] == 'PUT'){
     include("../../connect.php");

     if(isset($_GET['id'])){
        if($_GET['id'] !=""){
            $id = $_GET['id'];

            $search_id = $connect->query("SELECT * FROM bahan_proyek WHERE id='$id'");
            $user = $search_id->fetch_assoc();

            if($user){
                $data = json_decode(file_get_contents("php://input"));
    //die(var_dump($data));

                $name = $data->name;
                $tools = $data->tools;
                $bahasa_pemrograman = $data->bahasa_pemrograman;
                $delete = $connect->query(" UPDATE bahan_proyek SET name= '$name',tools = '$tools',bahasa_pemrograman = '$bahasa_pemrograman' WHERE id = '$id'");

                $array_api = response_json(200, 'berhasil mengupdate data');
            }
            else{
                $array_api = response_json(404, 'gagal menghapus data ' );
            }

    }
        else{
            $array_api = response_json(400, 'permintaan tidak sesuai' );
        }
     }
     else{
         $array_api = response_json(400, 'permintaan tidak sesuai' );
    }
}
else{ 
    $array_api = response_json(405, 'metode tidak diizinkan' );
}
    echo json_encode($array_api);
?>