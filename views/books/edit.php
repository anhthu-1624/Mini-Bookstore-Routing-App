<?php
$title = $title ?? 'Edit Book';
$book  = $book ?? [];
$error = $error ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <header class="topbar">
        <strong>📚 PHP Mini Bookstore</strong>
        <nav>
            <a href="/">Home</a>
            <a href="/books">Books</a>
            <a href="/books/create">Add Book</a>
            <a href="/books/export">Export CSV</a>
            <a href="/health">Health</a>
            <a href="/login">Login</a>
        </nav>
    </header>

    <main class="container">
        <h1>Edit Book</h1>
        <p>This form submits to <code>PUT /books/<?= $book['id'] ?></code>.</p>

        <?php if ($error): ?>
            <div class="alert danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form class="form-card" method="POST" action="/books/<?= $book['id'] ?>">
            <input type="hidden" name="_method" value="PUT">

            <div class="form-group">
                <label>Book title</label>
                <input type="text" name="name" value="<?= htmlspecialchars($book['name'] ?? '') ?>" placeholder="The Great Gatsby">
            </div>

            <div class="form-group">
                <label>Author</label>
                <input type="text" name="author" value="<?= htmlspecialchars($book['author'] ?? '') ?>" placeholder="F. Scott Fitzgerald">
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" value="<?= htmlspecialchars($book['category'] ?? '') ?>" placeholder="Classic">
            </div>

            <div class="form-group">
                <label>Price (VND)</label>
                <input type="number" name="price" value="<?= $book['price'] ?? '' ?>" placeholder="120000">
            </div>

            <div class="form-group">
                <label>Quantity</label>
                <input type="number" name="quantity" value="<?= $book['quantity'] ?? '' ?>" placeholder="10">
            </div>

            <button class="button" type="submit">Update Book</button>
            <a class="button secondary" href="/books/<?= $book['id'] ?>">Cancel</a>
        </form>
    </main>
</body>
</html>