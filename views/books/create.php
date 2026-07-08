<div class="content width-50" style="margin: auto">
    <h2>Add Book</h2>
    <form action="/books/create" method="post" enctype="multipart/form-data"
          class="flex flex-column justify-between items-center width-100"
          id="form" onsubmit="return validateForm()">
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
            <input type="file" name="img" id="img" accept="image/*">
        </div>

        <div class="input flex items-center justify-between width-100">
            <label for="file">File</label>
            <input type="file" name="file" id="file" accept=".pdf">
        </div>

        <div class="input flex items-center justify-between width-100">
            <label for="category_id">Select Category</label>
            <select name="category_id" id="category_id">
                <option value="">Select Category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category->id ?>"><?= $view->escape($category->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <button type="submit" name="add_book" class="button">Save</button>
        </div>
    </form>
</div>

<script>
    function validateForm() {
        const inputs = [
            document.getElementById('name'),
            document.getElementById('author'),
            document.getElementById('img'),
            document.getElementById('file'),
            document.getElementById('category_id'),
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
