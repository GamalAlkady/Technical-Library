<?php
require_once 'config.php';
session_start();

if (isset($_POST['add_book'])) {
    $name = $_POST['name'];
    $author = $_POST['author'];
    $category_id = $_POST['category_id'];
    $img = uploadFile('img', 'images');
    $file = uploadFile('file', 'files');
    if ($img !== false and $file !== false) {
        $sql = "INSERT INTO books (name,author,img,file,category_id) VALUES('$name','$author','$img','$file','$category_id')";

        if ($conn->query($sql) === TRUE) {
            header('location:books.php');
        }
    } else {
        header('location:add_book.php');
    }
    die();
}

if (isset($_POST['add_category'])) {
    $name = $_POST['name'];
    $img = uploadFile('img', 'images');
    if ($img !== false) {
        $sql = "INSERT INTO categories (name,img) VALUES('$name','$img')";

        if ($conn->query($sql) === TRUE) {
            header('location:categories.php');
        }
    } else {
        header('location:add_category.php');
    }
    die();
}

if (isset($_POST['delete_book'])) {
    $sql = 'DELETE FROM books where id=' . $_POST['delete_book'];
    if ($conn->query($sql)===TRUE){
        unlink($_POST['img']);
        unlink($_POST['file']);
    }
    header('location:'.$_POST['return_url']);
    die();
}


if (isset($_POST['delete_category'])) {
    $sql = 'DELETE FROM categories where id=' . $_POST['delete_category'];
    if ($conn->query($sql)===TRUE){
        unlink($_POST['img']);
    }    header('location:categories.php');
    die();
}
?>

    <!-- Functions -->
<?php
function uploadFile($name_photo, $base_folder, $old_photo = '')
{
    $fileName = (!empty($old_photo)) ? $_POST[$old_photo] : '';
    if (isset($_FILES["$name_photo"]) and !empty($_FILES[$name_photo]['name'])) {
        $oldFileName = $fileName;
        $target_dir = $base_folder . "/";
        $target_file = $target_dir . basename($_FILES["$name_photo"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $fileName = $base_folder . '/' . uniqid('', true) . '.' . $imageFileType;

        if (move_uploaded_file($_FILES["$name_photo"]["tmp_name"], $fileName)) {
            removeFile($oldFileName);
            return $fileName;
        } else {
            $_SESSION['error'] = "Sorry, there was an error uploading your file.";
            return false;
        }

    }
}

function removeFile($path)
{
    if (!empty($path) and file_exists($path)) {
        unlink($path);
    }
}

?>