<?php include 'header.php' ?>
<?php
require_once 'config.php';

$sql = "SELECT c.*,COUNT(b.id)  as number_books FROM `categories` c LEFT JOIN books b ON c.id=b.category_id GROUP BY c.id";
$categories = mysqli_query($conn, $sql);
?>

    <main>

        <div class="content">
            <div class="flex justify-between items-center">
                <div class="input flex items-center width-30">
                    <h3>Categories</h3>
                </div>
                <div>
                    <a href="add_category.php" class="button">Add Category</a>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="flex justify-start items-center flex-wrap">
                <?php
                while ($row = $categories->fetch_assoc()):
                    ?>
                    <div class="padding-1  width-25">
                        <div class="card">
                            <a href="books.php?category=<?= $row['id'] ?>">
                                <img src="<?= ($row['img'] != '') ? $row['img'] : 'images/coding.jfif' ?>"
                                     alt="<?= $row['name'] ?>"
                                     class="border-img" height="300">
                            </a>
                            <div class="padding-1">
                                <p><b>Name: </b> <?= $row['name'] ?></p>
                                <p><b>Number Books: </b> <?= $row['number_books'] ?></p>
                            </div>

                            <div class="width-100 flex justify-end items-center">
                                <form action="op.php" method="post" onsubmit="return confirmDelete()">
                                    <input type="hidden" name="img" value="<?=$row['img']?>">
                                    <button type="submit" name="delete_category" value="<?=$row['id']?>" class="button button-delete" >Delete</button>
                                </form>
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