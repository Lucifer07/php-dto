<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/DTO.php';

use SwiftDTO\DTO;

class TagDTO extends DTO
{
    public function __construct(
        public string $name,
        public string $color
    ) {}
}

class ArticleDTO extends DTO
{
    public function __construct(
        public string $title,
        public string $content,
        public string $author,
        public \DateTimeImmutable $publishedAt,
        public array $tags = []
    ) {}
}

echo "=== Array & Collection Handling ===\n\n";

echo "1. Single Article:\n";
$articlePayload = [
    'title' => 'Getting Started with PHP DTOs',
    'content' => 'Learn how to use Data Transfer Objects...',
    'author' => 'John Doe',
    'published_at' => '2024-01-28 10:00:00',
    'tags' => [
        ['name' => 'PHP', 'color' => '#777BB4'],
        ['name' => 'DTO', 'color' => '#4F5D95'],
        ['name' => 'Tutorial', 'color' => '#E64A19']
    ]
];

$article = ArticleDTO::fromArray($articlePayload);
echo "  Title: " . $article->title . "\n";
echo "  Author: " . $article->author . "\n";
echo "  Published: " . $article->publishedAt->format('Y-m-d') . "\n";
echo "  Tags:\n";

foreach ($article->tags as $tag) {
    echo "    - " . $tag['name'] . " (" . $tag['color'] . ")\n";
}

echo "\n2. Article Collection:\n";
$articlesPayload = [
    [
        'title' => 'First Article',
        'content' => 'Content of first article...',
        'author' => 'Alice',
        'published_at' => '2024-01-20 08:00:00',
        'tags' => []
    ],
    [
        'title' => 'Second Article',
        'content' => 'Content of second article...',
        'author' => 'Bob',
        'published_at' => '2024-01-22 14:30:00',
        'tags' => [
            ['name' => 'News', 'color' => '#FF5722']
        ]
    ],
    [
        'title' => 'Third Article',
        'content' => 'Content of third article...',
        'author' => 'Charlie',
        'published_at' => '2024-01-25 11:15:00',
        'tags' => [
            ['name' => 'Feature', 'color' => '#2196F3'],
            ['name' => 'Release', 'color' => '#4CAF50']
        ]
    ]
];

$articles = array_map(fn($data) => ArticleDTO::fromArray($data), $articlesPayload);

echo "  Total Articles: " . count($articles) . "\n";
foreach ($articles as $index => $article) {
    echo "  " . ($index + 1) . ". " . $article->title . " by " . $article->author . "\n";
}

echo "\n3. Convert Collection to Array:\n";
$articlesArray = array_map(fn($article) => $article->toArray(), $articles);
echo "  JSON Output:\n";
echo json_encode($articlesArray, JSON_PRETTY_PRINT) . "\n";

echo "\n4. Filter Articles by Tag Color:\n";
$blueArticles = array_filter($articles, function($article) {
    return !empty($article->tags) && 
           in_array('#2196F3', array_column($article->tags, 'color'));
});

echo "  Articles with blue tags: " . count($blueArticles) . "\n";
foreach ($blueArticles as $article) {
    echo "    - " . $article->title . "\n";
}

echo "\n5. Article Statistics:\n";
$totalTags = array_sum(array_map(fn($article) => count($article->tags), $articles));
echo "  Total tags across all articles: " . $totalTags . "\n";

$uniqueColors = [];
foreach ($articles as $article) {
    foreach ($article->tags as $tag) {
        $uniqueColors[$tag['color']] = true;
    }
}
echo "  Unique tag colors: " . count($uniqueColors) . "\n";