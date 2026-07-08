<?php include 'header.php' ?>
    <main>

        <div class="content width-50" style="margin: auto">

            <form action="op.php" method="post" enctype="multipart/form-data"
                  class="flex flex-column justify-between items-center" id="form" onsubmit="return validateForm()">
                <div class="input flex items-center justify-between width-100">
                    <label for="name">Category Name</label>
                    <input type="text" name="name" id="name">
                </div>


                <div class="input flex items-center justify-between width-100">
                    <label for="img">Image</label>
                    <input type="file" name="img" id="img">
                </div>

                <div>
                    <button type="submit" name="add_category" class="button">Save</button>
                </div>
            </form>
        </div>


    </main>

    <script>
        function validateForm() {
            let inputs=[];
            inputs[0] = document.getElementById('name')
            inputs[1] = document.getElementById('img')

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