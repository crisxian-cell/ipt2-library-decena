<?php
// Part 5: Read the books table from MySQL and return it as JSON.
header('Content-Type: application/json');

// PHP 8+: turn off exceptions so our own connect_error check runs.
mysqli_report(MYSQLI_REPORT_OFF);

$conn = @new mysqli('localhost', 'root', '', 'ipt2');

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed'], JSON_PRETTY_PRINT);
    exit;
}

$result = $conn->query('SELECT * FROM books ORDER BY isbn');

if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Query failed'], JSON_PRETTY_PRINT);
    exit;
}

$rows = $result->fetch_all(MYSQLI_ASSOC);

// A database row is flat and every value is a string, so reshape each one
// to match the Part 2 data types.
$books = [];
foreach ($rows as $row) {
    $books[] = [
        'isbn'      => $row['isbn'],
        'title'     => $row['title'],
        'author'    => $row['author'],
        'year'      => (int) $row['year'],
        'copies'    => (int) $row['copies'],
        'available' => ((int) $row['available'] === 1),
        'subtitle'  => $row['subtitle'],   // NULL in MySQL stays null
        'genres'    => $row['genres'] === '' ? [] : array_map('trim', explode(',', $row['genres'])),
        'shelf'     => [
            'floor'   => (int) $row['shelf_floor'],
            'section' => $row['shelf_section']
        ]
    ];
}

echo json_encode([
    'count' => count($books),
    'books' => $books
], JSON_PRETTY_PRINT);

$conn->close();
