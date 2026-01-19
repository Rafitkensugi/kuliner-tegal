<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'db_tegal');

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if(isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = MD5($_POST['password']);
    
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $cek = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($cek) > 0) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header('Location: index.php');
    } else {
        header('Location: index.php?error=1');
    }
    exit;
}

if(isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

if(isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $gambar = $_FILES['gambar'];
    
    $ekstensi = strtolower(pathinfo($gambar['name'], PATHINFO_EXTENSION));
    $ekstensiValid = ['jpg', 'jpeg', 'png', 'gif'];
    
    if(in_array($ekstensi, $ekstensiValid)) {
        if($gambar['size'] < 2000000) {
            $namaFile = uniqid() . '.' . $ekstensi;
            
            if(move_uploaded_file($gambar['tmp_name'], 'uploads/' . $namaFile)) {
                mysqli_query($conn, "INSERT INTO makanan (nama, gambar) VALUES ('$nama', '$namaFile')");
                header('Location: index.php?success=tambah');
            }
        }
    }
    exit;
}

if(isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    
    if($_FILES['gambar']['error'] == 0) {
        $gambar = $_FILES['gambar'];
        $ekstensi = strtolower(pathinfo($gambar['name'], PATHINFO_EXTENSION));
        $namaFile = uniqid() . '.' . $ekstensi;
        
        move_uploaded_file($gambar['tmp_name'], 'uploads/' . $namaFile);
        mysqli_query($conn, "UPDATE makanan SET nama='$nama', gambar='$namaFile' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE makanan SET nama='$nama' WHERE id=$id");
    }
    
    header('Location: index.php?success=edit');
    exit;
}

if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    $result = mysqli_query($conn, "SELECT gambar FROM makanan WHERE id=$id");
    $data = mysqli_fetch_assoc($result);
    
    if(file_exists('uploads/' . $data['gambar'])) {
        unlink('uploads/' . $data['gambar']);
    }
    
    mysqli_query($conn, "DELETE FROM makanan WHERE id=$id");
    header('Location: index.php?success=hapus');
    exit;
}

header('Location: index.php');
?>