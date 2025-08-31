<?php
include 'connection.php';

function ambil_data() {
    global $connection;

    $data = mysqli_query($connection, "SELECT * FROM biodatas");
    while($d = mysqli_fetch_array($data)){
        $hasil[] = $d;
    }
    return $hasil;
}

function tambah_data($nim, $nama, $jk, $tgl_lahir) {
    global $connection;

    mysqli_query($connection, "INSERT INTO biodatas (nim, nama, jenis_kelamin, tgl_lahir) VALUES ('$nim', '$nama', '$jk', '$tgl_lahir')");
    header("Location: ../index.php");
}

function cari_data($id) {
    global $connection;

    $query = mysqli_query($connection, "SELECT * FROM biodatas WHERE id = $id");
    $data = mysqli_fetch_assoc($query);

    return $data;
}

function edit_data($id, $nim, $nama, $jk, $tgl_lahir) {
    global $connection;

    mysqli_query($connection, "UPDATE biodatas SET nim = '$nim', nama = '$nama', jenis_kelamin = '$jk', tgl_lahir = '$tgl_lahir' WHERE id = $id");
    header("Location: ../index.php");
}

function delete_data($id) {
    global $connection;

    mysqli_query($connection, "DELETE FROM biodatas WHERE id = $id");
}

?>