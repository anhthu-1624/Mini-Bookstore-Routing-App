<?php
$title   = $title ?? 'Books';
$books   = $books ?? [];
$created = $created ?? false;

function stockStatus(int $quantity): string {
    if ($quantity <= 0) return 'Out of stock';
    if ($quantity <= 5) return 'Low stock';
    return 'Available';
}

function stockClass(int $quantity): string {
    if ($quantity <= 0) return 'danger';
    if ($quantity <= 5) return 'warning';
    return 'success';
}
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
        <?php if ($created): ?>
            <div class="alert success">
                Book added successfully. Redirect response worked.
            </div>
        <?php endif; ?>

        <div class="page-header">
            <div>
                <h1>Book List</h1>
                <p>This page is handled by BookController@index.</p>
            </div>
            <div>
                <a class="button" href="/books/export">Export CSV</a>
                <a class="button" href="/books/create">Add Book</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Name</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= htmlspecialchars($book['sku']) ?></td>
                        <td>
                            <a href="/books/<?= $book['id'] ?>">
                                <?= htmlspecialchars($book['name']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($book['author']) ?></td>
                        <td><?= htmlspecialchars($book['category']) ?></td>
                        <td><?= number_format($book['price']) ?> VND</td>
                        <td><?= htmlspecialchars((string) $book['quantity']) ?></td>
                        <td>
                            <span class="badge <?= stockClass((int) $book['quantity']) ?>">
                                <?= stockStatus((int) $book['quantity']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="/books/<?= $book['id'] ?>">View</a>
                            &nbsp;|&nbsp;
                            <a href="/books/<?= $book['id'] ?>/edit">Edit</a>
                            &nbsp;|&nbsp;
                            <form method="POST" action="/books/<?= $book['id'] ?>" style="display:inline">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" onclick="return confirm('Delete this book?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>