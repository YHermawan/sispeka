<?php 
include "../assets/conn/config.php";
$function_name = htmlspecialchars($_POST['function_name']);
$jabatan_id = htmlspecialchars($_POST['jabatan_id']);

switch ($function_name) {
    case 'getBagian':
        getBagian();
        break;

        default:
        break;
    }


function getBagian() {
    global $conn;
    global $jabatan_id;

    $bagian = [];
    $querybagian = mysqli_query($conn,"SELECT id, pilih_bagian FROM bagian WHERE jabatan_id=$jabatan_id");
    while($data = mysqli_fetch_assoc($querybagian)) {
        $bagian[] = $data;
}
echo json_encode($bagian);

}

?>