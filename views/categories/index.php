<div class="content">
    <div class="flex justify-between items-center">
        <div class="input flex items-center width-30">
            <h3>Categories</h3>
        </div>
        <div>
            <a href="/categories/create" class="button">Add Category</a>
        </div>
    </div>
</div>

<div class="content">
    <div class="flex justify-start items-center flex-wrap">
        <?php foreach ($categories as $category): ?>
            <div class="padding-1 width-25">
                <div class="card">
                    <a href="/books?category=<?= $category->id ?>">
                        <img src="<?= $category->img ? $view->escape($category->img) : '/uploads/images/coding.jfif' ?>"
                             alt="<?= $view->escape($category->name) ?>"
                             class="border-img" height="300">
                    </a>
                    <div class="padding-1">
                        <p><b>Name:</b> <?= $view->escape($category->name) ?></p>
                        <p><b>Number Books:</b> <?= $category->numberBooks ?></p>
                    </div>

                    <div class="width-100 flex justify-end items-center">
                        <form action="/categories/<?= $category->id ?>/delete" method="post"
                              onsubmit="return confirmDelete()">
                            <button type="submit" class="button button-delete">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    function confirmDelete() {
        return confirm('Do you really want to delete this category?');
    }
</script>
