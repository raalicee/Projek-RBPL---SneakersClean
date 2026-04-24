<?php
include "koneksi.php";

if (isset($_POST['btn_garansi'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $garansi = mysqli_real_escape_string($conn, $_POST['garansi']);

    $sql = "UPDATE orders SET garansi = '$garansi' WHERE id = '$id'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        header("Location: updateStatus.php?id=$id");
        exit();
    } else {
        echo "Gagal menyimpan garansi: " . mysqli_error($conn);
    }
}
?>