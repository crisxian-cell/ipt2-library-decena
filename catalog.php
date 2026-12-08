<?php
// Part 3: Read books.json and show the books as an HTML table.

$json = @file_get_contents(__DIR__ . '/books.json');
if ($json === false) {
    echo 'Could not read books.json';
    exit;
}

$data = json_decode($json, true);

// Stop if the JSON is invalid and show the reason.
if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
    echo 'Invalid JSON: ' . htmlspecialchars(json_last_error_msg());
    exit;
}

$books = $data['books'];

$totalCopies = 0;
$availableBooks = 0;
foreach ($books as $b) {
    $totalCopies += $b['copies'];
    if ($b['available'] === true) {
        $availableBooks++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($data['library']) ?> Catalog</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #1f4e79; color: #fff; }
        tr:nth-child(even) { background: #f2f6fb; }
        .subtitle { font-size: 0.85em; color: #666; }
        .available { color: green; font-weight: bold; }
        .borrowed { color: #b00; font-weight: bold; }
    </style>
</head>
<body>
    <h1><?= htmlspecialchars($data['library']) ?> Catalog</h1>

    <table>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Year</th>
            <th>Genres</th>
            <th>Shelf</th>
            <th>Status</th>
        </tr>
        <?php foreach ($books as $b): ?>
        <tr>
            <td>
                <?= htmlspecialchars($b['title']) ?>
                <?php if ($b['subtitle'] !== null): ?>
                    <br><small class="subtitle"><?= htmlspecialchars($b['subtitle']) ?></small>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($b['author']) ?></td>
            <td><?= htmlspecialchars($b['year']) ?></td>
            <td><?= htmlspecialchars(implode(', ', $b['genres'])) ?></td>
            <td>Floor <?= htmlspecialchars($b['shelf']['floor']) ?> &middot; <?= htmlspecialchars($b['shelf']['section']) ?></td>
            <td>
                <?php if ($b['available'] === true): ?>
                    <span class="available">Available</span>
                <?php else: ?>
                    <span class="borrowed">Borrowed</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><strong>Total copies:</strong> <?= htmlspecialchars($totalCopies) ?></p>
    <p><strong>Available books:</strong> <?= htmlspecialchars($availableBooks) ?></p>
</body>
</html>
