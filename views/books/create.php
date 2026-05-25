<?php
$title = $title ?? 'Add New Book';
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
        <h1>Add New Book</h1>
        <p>This form submits to <code>POST /books</code>.</p>

        <?php if ($error): ?>
            <div class="alert danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form class="form-card" method="POST" action="/books">
            <div class="form-group">
                <label>Book title</label>
                <input type="text" name="name" placeholder="The Great Gatsby">
            </div>

            <div class="form-group">
                <label>Author</label>
                <input type="text" name="author" placeholder="F. Scott Fitzgerald">
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" placeholder="Classic">
            </div>

            <div class="form-group">
                <label>Price (VND)</label>
                <input type="number" name="price" placeholder="120000">
            </div>

            <div class="form-group">
                <label>Quantity</label>
                <input type="number" name="quantity" placeholder="10">
            </div>

            <button class="button" type="submit">Save Book</button>
            <a class="button secondary" href="/books">Back to Books</a>
        </form>
    </main>
</body>
</html>