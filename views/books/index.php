<div class="content">
    <div class="flex justify-between items-center">
        <div class="input flex items-center width-30">
            <h3>Books</h3>
        </div>
        <div>
            <a href="/books/create" class="button">Add Book</a>
        </div>
    </div>
</div>

<div class="content" style="box-shadow: none">
    <div class="flex justify-between items-center flex-wrap">
        <?php if (empty($books)): ?>
            <div class="alert">No Books Found!</div>
        <?php endif; ?>

        <?php foreach ($books as $book): ?>
            <div class="padding-1 width-50">
                <div class="card flex">
                    <div class="width-50 padding-1 outline" style="margin-right: 30px;">
                        <img src="<?= $book->img ? $view->escape($book->img) : '/uploads/images/coding.jfif' ?>"
                             alt="<?= $view->escape($book->name) ?>" height="250">
                    </div>
                    <div class="container flex flex-column justify-between">
                        <div>
                            <a href="<?= $view->escape($book->file) ?>"><?= $view->escape($book->name) ?></a>
                            <p>Author: <?= $view->escape($book->author) ?></p>
                            <p>Category: <?= $view->escape($book->categoryName ?? '') ?></p>
                            <p>Created At: <?= $view->escape($book->createdAt ?? '') ?></p>
                        </div>

                        <div class="width-100 flex justify-end items-center">
                            <form action="/books/<?= $book->id ?>/delete" method="post"
                                  onsubmit="return confirmDelete()">
                                <button type="submit" class="button button-delete">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
        <div class="flex justify-center items-center padding-1">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="/books?<?= $categoryId ? "category={$categoryId}&" : '' ?>page=<?= $i ?>"
                   class="button <?= $i === $currentPage ? 'button-active' : '' ?>"
                   style="<?= $i === $currentPage ? 'background-color: #007bff; color: white;' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    function confirmDelete() {
        return confirm('Do you really want to delete this book?');
    }
</script>
