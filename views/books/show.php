<?php
$title = $title ?? 'Book Detail';
$book  = $book ?? [];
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
        <div class="page-header">
            <div>
                <h1><?= htmlspecialchars($book['name']) ?></h1>
                <p>This page is handled by <code>BookController@show</code>.</p>
            </div>
            <div>
                <a class="button" href="/books/<?= $book['id'] ?>/edit">Edit</a>
                <form method="POST" action="/books/<?= $book['id'] ?>" style="display:inline">
                    <input type="hidden" name="_method" value="DELETE">
                    <button class="button danger" type="submit" onclick="return confirm('Delete this book?')">Delete</button>
                </form>
            </div>
        </div>

        <div class="form-card">
            <div class="form-group">
                <label>SKU</label>
                <p><?= htmlspecialchars($book['sku']) ?></p>
            </div>

            <div class="form-group">
                <label>Author</label>
                <p><?= htmlspecialchars($book['author']) ?></p>
            </div>

            <div class="form-group">
                <label>Category</label>
                <p><?= htmlspecialchars($book['category']) ?></p>
            </div>

            <div class="form-group">
                <label>Price</label>
                <p><?= number_format($book['price']) ?> VND</p>
            </div>

            <div class="form-group">
                <label>Quantity</label>
                <p><?= htmlspecialchars((string) $book['quantity']) ?></p>
            </div>

            <div class="form-group">
                <label>Status</label>
                <p>
                    <?php
                    $qty = (int) $book['quantity'];
                    $status = $qty <= 0 ? 'Out of stock' : ($qty <= 5 ? 'Low stock' : 'Available');
                    $class  = $qty <= 0 ? 'danger'       : ($qty <= 5 ? 'warning'    : 'success');
                    ?>
                    <span class="badge <?= $class ?>"><?= $status ?></span>
                </p>
            </div>
        </div>

        <a class="button secondary" href="/books">Back to Books</a>
    </main>
</body>
</html>