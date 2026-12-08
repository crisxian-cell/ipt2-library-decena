<?php
// Part 4: Return the catalog as JSON, with optional filters.
header('Content-Type: application/json');

$data = json_decode(file_get_contents(__DIR__ . '/books.json'), true);

if ($data === null) {
    http_response_code(500);
    echo json_encode(['error' => 'Invalid JSON: ' . json_last_error_msg()], JSON_PRETTY_PRINT);
    exit;
}

$books = $data['books'];

// ?genre=Poetry
if (isset($_GET['genre']) && $_GET['genre'] !== '') {
    $genre = $_GET['genre'];
    $books = array_filter($books, function ($b) use ($genre) {
        return in_array($genre, $b['genres']);
    });
}

// ?available=true or ?available=false
// $_GET['available'] is the TEXT "true"/"false", so compare it as text first.
if (isset($_GET['available']) && ($_GET['available'] === 'true' || $_GET['available'] === 'false')) {
    $wanted = ($_GET['available'] === 'true');
    $books = array_filter($books, function ($b) use ($wanted) {
        return $b['available'] === $wanted;
    });
}

// Re-number the keys so "books" stays a JSON array.
$books = array_values($books);

echo json_encode([
    'count' => count($books),
    'books' => $books
], JSON_PRETTY_PRINT);
