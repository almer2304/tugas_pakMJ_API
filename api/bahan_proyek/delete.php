<?php
header('Content-Type: application/json');
include("helper.php");

if($_SERVER['REQUEST_METHOD'] == 'DELETE'){
     include("../../connect.php");

     if(isset($_GET['id'])){
        if($_GET['id'] !=""){
            $id = $_GET['id'];

            $search_id = $connect->query("SELECT * FROM bahan_proyek WHERE id='$id'");
            $user = $search_id->fetch_assoc();

            if($user != ""){
                $delete = $connect->query("DELETE FROM bahan_proyek WHERE id='$id'");

                $array_api = response_json(200, 'berhasil menghapus data user');
            }
            else{
                $array_api = response_json(404, 'gagal menghapus data user. user tidak' );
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