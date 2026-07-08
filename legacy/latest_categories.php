<?php
require_once 'config.php';

$sql = "SELECT * FROM categories order by id desc limit 3";
//$sql.=' order by id desc';
$categories = mysqli_query($conn, $sql);
?>

<div class="content">
    <h2>Latest Categories</h2>
    <div class="flex justify-start items-center">
        <?php
        while ($row = $categories->fetch_assoc()):
            ?>
            <a href="books.php?category=<?=$row['id']?>" class="padding-1 flex-3">
                <div class="card">
                    <img src="<?= ($row['img'] != '') ? $row['img'] : 'images/coding.jfif' ?>" alt="<?=$row['name']?>"
                         style="" height="300" >
                    <div class="container">
                        <p><?=$row['name']?></p>
                    </div>
                </div>
            </a>
        <?php
        endwhile;
        ?>
    </div>
</div>

