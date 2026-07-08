<?php include 'header.php' ?>
<?php
require_once 'config.php';

if (isset($_GET['category'])) $category=$_GET['category'];

$sql = "SELECT b.*,c.name as category FROM books b JOIN categories c ON b.category_id = c.id";

if (isset($category)) {
    $sql = "SELECT b.*,c.name as category FROM books b JOIN categories c ON b.category_id = c.id where c.id=$category";
}

$books = mysqli_query($conn, $sql);
?>

    <main>

        <div class="content">
            <div class="flex justify-between items-center">
                <div class="input flex items-center width-30">
                    <h3>Books</h3>
                </div>

                <div>
                    <a href="add_book.php"  class="button">Add Book</a>
                </div>
            </div>
        </div>

        <div class="content" style="box-shadow: none">
            <div class="flex justify-between items-center flex-wrap">
                <?php
                if ($books->num_rows==0){
                    echo '<div class="alert">No Books Found!!!</div>';
                }
                while ($row = $books->fetch_assoc()):
                    ?>
                    <div class="padding-1  width-50">
                        <div class="card flex">
                            <div class="width-50 padding-1 outline" style="margin-right: 30px; ">
                                <img src="<?= ($row['img'] != '') ? $row['img'] : 'images/coding.jfif' ?>" alt="<?=$row['name']?>" height="250">
                            </div>
                            <div class="container flex flex-column justify-between">
                                <div>
                                    <a href="<?=$row['file']?>"><?=$row['name']?></a>

                                    <p>Author: <?=$row['author']?></p>
                                    <p>Category: <?=$row['category']?></p>
                                    <p>Created At: <?=$row['created_at']?></p>
                                </div>

                                <div class="width-100 flex justify-end items-center">
                                    <form action="op.php" method="post" onsubmit="return confirmDelete()">
                                        <input type="hidden" name="img" value="<?=$row['img']?>">
                                        <input type="hidden" name="return_url" value="books.php<?=(isset($category)?"?category=$category":'')?>">
                                        <input type="hidden" name="file" value="<?=$row['file']?>">
                                        <button type="submit" name="delete_book" value="<?=$row['id']?>" class="button button-delete" >Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                endwhile;
                ?>
            </div>
        </div>

    </main>

    <script>
        function confirmDelete(){
            if (confirm('Do you really want to delete this category?'))
                return true;
            return false;
        }
    </script>
<?php include 'footer.php' ?>