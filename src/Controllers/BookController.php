<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Response;

class BookController
{
    // GET /books
    public function index(): void
    {
        $books = $this->getBooks();

        Response::view('books/index', [
            'title' => 'Book List',
            'books' => $books,
            'created' => ($_GET['created'] ?? '') === '1'
        ]);
    }

    // GET /books/{id}
    public function show(string $id): void
    {
        $book = $this->findBook((int) $id);

        if ($book === null) {
            Response::notFound('Book not found');
        }

        Response::view('books/show', [
            'title' => $book['name'],
            'book'  => $book
        ]);
    }

    // GET /books/create
    public function create(): void
    {
        Response::view('books/create', [
            'title' => 'Add New Book',
            'error' => null
        ]);
    }

    // POST /books
    public function store(): void
    {
        $name     = trim($_POST['name']     ?? '');
        $author   = trim($_POST['author']   ?? '');
        $category = trim($_POST['category'] ?? '');
        $price    = (int) ($_POST['price']    ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);

        if ($name === '' || $author === '' || $category === '' || $price <= 0 || $quantity < 0) {
            Response::view('books/create', [
                'title' => 'Add New Book',
                'error' => 'Please fill in all fields correctly.'
            ], 422);
        }

        Response::flash('success', "Book \"{$name}\" has been added.");
        Response::redirect('/books?created=1');
    }

    // GET /books/{id}/edit
    public function edit(string $id): void
    {
        $book = $this->findBook((int) $id);

        if ($book === null) {
            Response::notFound('Book not found');
        }

        Response::view('books/edit', [
            'title' => 'Edit Book',
            'book'  => $book,
            'error' => null
        ]);
    }

    // PUT /books/{id}
    public function update(string $id): void
    {
        $book = $this->findBook((int) $id);

        if ($book === null) {
            Response::notFound('Book not found');
        }

        $name     = trim($_POST['name']     ?? '');
        $author   = trim($_POST['author']   ?? '');
        $category = trim($_POST['category'] ?? '');
        $price    = (int) ($_POST['price']    ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);

        if ($name === '' || $author === '' || $category === '' || $price <= 0 || $quantity < 0) {
            Response::view('books/edit', [
                'title' => 'Edit Book',
                'book'  => $book,
                'error' => 'Please fill in all fields correctly.'
            ], 422);
        }

        Response::flash('success', "Book \"{$name}\" has been updated.");
        Response::redirect('/books');
    }

    // DELETE /books/{id}
    public function destroy(string $id): void
    {
        $book = $this->findBook((int) $id);

        if ($book === null) {
            Response::notFound('Book not found');
        }

        Response::flash('success', "Book \"{$book['name']}\" has been deleted.");
        Response::redirect('/books');
    }

    // GET /books/export
    public function export(): void
    {
        $books = $this->getBooks();
        Response::csv('books.csv', $books);
    }

    // ── Helpers ───────────────────────────────────────────────────
    private function getBooks(): array
    {
        return require dirname(__DIR__) . '/Data/books.php';
    }

    private function findBook(int $id): ?array
    {
        foreach ($this->getBooks() as $book) {
            if ($book['id'] === $id) {
                return $book;
            }
        }

        return null;
    }
}