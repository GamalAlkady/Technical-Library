<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $view->escape($title ?? 'Technical Library') ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/global.css">
</head>
<body>
    <header>
        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="/categories">Categories</a></li>
            <li><a href="/books">Books</a></li>
            <?php if ($session->has('user_id')): ?>
                <li style="margin-left:auto;"><a href="/logout">Logout (<?= $view->escape($session->get('username')) ?>)</a></li>
            <?php else: ?>
                <li style="margin-left:auto;"><a href="/login">Login</a></li>
                <li><a href="/register">Register</a></li>
            <?php endif; ?>
        </ul>
    </header>

    <main>
        <?php if ($view->hasFlash('success')): ?>
            <div class="alert alert-success"><?= $view->escape($view->flash('success')) ?></div>
        <?php endif; ?>

        <?php if ($view->hasFlash('error')): ?>
            <div class="alert alert-error"><?= $view->escape($view->flash('error')) ?></div>
        <?php endif; ?>

        <?php if ($view->hasFlash('errors')): ?>
            <?php foreach ($view->flash('errors') as $field => $msg): ?>
                <div class="alert alert-error"><?= $view->escape($msg) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?= $content ?>
    </main>

</body>
</html>
