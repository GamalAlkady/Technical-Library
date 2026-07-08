<div class="content width-50" style="margin: auto">
    <h2>Add Category</h2>
    <form action="/categories/create" method="post" enctype="multipart/form-data"
          class="flex flex-column justify-between items-center width-100"
          id="form" onsubmit="return validateForm()">
        <div class="input flex items-center justify-between width-100">
            <label for="name">Category Name</label>
            <input type="text" name="name" id="name">
        </div>

        <div class="input flex items-center justify-between width-100">
            <label for="img">Image</label>
            <input type="file" name="img" id="img" accept="image/*">
        </div>

        <div>
            <button type="submit" class="button">Save</button>
        </div>
    </form>
</div>

<script>
    function validateForm() {
        const inputs = [
            document.getElementById('name'),
            document.getElementById('img'),
        ];

        document.querySelectorAll('.alert-input').forEach(el => el.remove());

        let hasError = false;
        for (const input of inputs) {
            if (input.value === '') {
                const parent = input.parentNode;
                const alert = document.createElement('div');
                alert.classList.add('alert-input');
                alert.innerHTML = 'This field is required';
                parent.parentNode.insertBefore(alert, parent.nextSibling);
                hasError = true;
            }
        }

        return !hasError;
    }
</script>
