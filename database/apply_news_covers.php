<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/news_cover.php';

$covers = hug_news_stock_covers();
$stmt = $pdo->prepare('UPDATE news SET cover_image = :img WHERE title = :title');

foreach ($covers as $title => $url) {
    $stmt->execute([':img' => $url, ':title' => $title]);
    echo "Updated: {$title} ({$stmt->rowCount()} row(s))\n";
}

echo "Done.\n";