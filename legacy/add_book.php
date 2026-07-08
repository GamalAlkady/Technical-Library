<?php include 'header.php' ?>

<?php
require_once 'config.php';

$sql = "SELECT * FROM categories";
$categories = mysqli_query($conn, $sql)
?>
    <main>

        <div class="content width-50" style="margin: auto">
            <form action="op.php" method="post" enctype="multipart/form-data"
                  class="flex flex-column justify-between items-center" id="form" onsubmit="return validateForm()">
                <div class="input flex items-center justify-between width-100">
                    <label for="name">Book Name</label>
                    <input type="text" name="name" id="name">

                </div>


                <div class="input flex items-center justify-between width-100">
                    <label for="author">Author</label>
                    <input type="text" name="author" id="author">
                </div>


                <div class="input flex items-center justify-between width-100">
                    <label for="img">Image</label>
                    <input type="file" name="img" id="img">
                </div>

                <div class="input flex items-center justify-between width-100">
                    <label for="file">File</label>
                    <input type="file" name="file" id="file">
                </div>

                <div class="input flex items-center justify-between width-100">
                    <label for="category_id">Select Category</label>
                    <select name="category_id" id="category_id">
                        <option value="">Select Category</option>
                        <?php
                        while ($category = $categories->fetch_assoc()):
                            echo "<option value=" . $category['id'] . ">" . $category['name'] . "</option>";
                        endwhile;
                        ?>
                    </select>
                </div>

                <div>
                    <button type="submit" name="add_book" class="button">Save</button>
                </div>
            </form>
        </div>


    </main>

    <script>
        function validateForm() {
            let inputs=[];
            inputs[0] = document.getElementById('name')
            inputs[1] = document.getElementById('author')
            inputs[2] = document.getElementById('img')
            inputs[3] = document.getElementById('file')
            inputs[4] = document.getElementById('category_id')

            alertInputs = document.getElementsByClassName('alert-input')
            while (alertInputs.length>0) {
                alertInputs[0].remove()
            }

            let parent = ''
            for (let input of inputs) {
                if (input.value === '') {
                    parent = input.parentNode
                    parent.parentNode.insertBefore(createAlertInput(), parent.nextSibling)
                }
            }

            if (parent !== '') {
                return false;
            }

            return true;
        }

        function createAlertInput(){
            let alertInput = document.createElement('div')
            alertInput.classList.add('alert-input')
            alertInput.innerHTML = 'This field is required '
            return alertInput;
        }
    </script>

<?php include 'footer.php' ?>