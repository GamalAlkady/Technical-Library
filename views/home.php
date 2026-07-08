<div class="img-top">
    <img src="/uploads/images/coding.jfif" alt="it">

    <div class="overlay">
        <div class="width-100 color-white"><h1>Technical Library</h1></div>
        <div class="width-100 color-white">
            <h3>The oldest library in the Middle East</h3>
        </div>
    </div>
</div>

<div class="content">
    <p>
        Technical library is a collection of books that primarily focus on various aspects of technology.
        The library contains books on programming languages, software engineering, computer networking,
        cybersecurity, artificial intelligence, and many other relevant topics.
    </p>
    <p>
        The library is organized in a systematic manner, with books arranged according to their respective
        genres and subjects. Each book is labeled with its title, author, and publication date to help
        users quickly locate the resources they need.
    </p>
    <p>
        In addition to physical books, the library also offers access to a wide range of digital resources,
        including e-books, online journals, and databases. These resources are accessible through the
        library's website and can be accessed remotely by registered members.
    </p>
</div>

<div class="content">
    <h2>Latest Categories</h2>
    <div class="flex justify-start items-center">
        <?php foreach ($latestCategories as $category): ?>
            <a href="/books?category=<?= $category->id ?>" class="padding-1 flex-3">
                <div class="card">
                    <img src="<?= $category->img ? $view->escape($category->img) : '/uploads/images/coding.jfif' ?>"
                         alt="<?= $view->escape($category->name) ?>"
                         style="" height="300">
                    <div class="container">
                        <p><?= $view->escape($category->name) ?></p>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>
