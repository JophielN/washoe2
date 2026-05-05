<?php
require_once __DIR__ . '/../config/app.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$answers = $data['answers'] ?? [];

// Recommendation logic based on user answers
$score = ['standard' => 0, 'deep' => 0, 'express' => 0];

// Q1: Shoe condition
$condition = $answers['condition'] ?? '';
if ($condition === 'ringan') {
    $score['standard'] += 3;
    $score['express'] += 2;
} elseif ($condition === 'sedang') {
    $score['standard'] += 1;
    $score['deep'] += 3;
} elseif ($condition === 'berat') {
    $score['deep'] += 4;
}

// Q2: Material
$material = $answers['material'] ?? '';
if ($material === 'canvas') {
    $score['standard'] += 2;
} elseif ($material === 'leather') {
    $score['deep'] += 3;
} elseif ($material === 'suede') {
    $score['deep'] += 4;
} elseif ($material === 'mesh') {
    $score['standard'] += 2;
    $score['express'] += 1;
}

// Q3: Urgency
$urgency = $answers['urgency'] ?? '';
if ($urgency === 'santai') {
    $score['standard'] += 2;
    $score['deep'] += 2;
} elseif ($urgency === 'cepat') {
    $score['express'] += 5;
}

// Q4: Stain type
$stain = $answers['stain'] ?? '';
if ($stain === 'debu') {
    $score['standard'] += 3;
    $score['express'] += 2;
} elseif ($stain === 'noda') {
    $score['deep'] += 3;
    $score['standard'] += 1;
} elseif ($stain === 'jamur') {
    $score['deep'] += 5;
}

// Q5: Budget
$budget = $answers['budget'] ?? '';
if ($budget === 'hemat') {
    $score['standard'] += 3;
} elseif ($budget === 'normal') {
    $score['standard'] += 1;
    $score['deep'] += 2;
} elseif ($budget === 'premium') {
    $score['deep'] += 3;
}

// Get services from DB
$db = getDB();
$services = $db->query("SELECT * FROM services WHERE is_active = 1 ORDER BY price ASC")->fetchAll();

// Map service names to score keys
$recommendations = [];
foreach ($services as $s) {
    $name = strtolower($s['name']);
    $key = 'standard';
    if (strpos($name, 'deep') !== false) $key = 'deep';
    elseif (strpos($name, 'express') !== false) $key = 'express';
    
    $recommendations[] = [
        'id' => $s['id'],
        'name' => $s['name'],
        'price' => $s['price'],
        'duration' => $s['duration'],
        'description' => $s['description'],
        'score' => $score[$key],
        'key' => $key
    ];
}

// Sort by score descending
usort($recommendations, fn($a, $b) => $b['score'] - $a['score']);

$best = $recommendations[0];

// Generate AI-like explanation
$reasons = [];
if ($condition === 'berat') $reasons[] = 'sepatu kamu cukup kotor';
elseif ($condition === 'sedang') $reasons[] = 'sepatu kamu ada beberapa noda';
elseif ($condition === 'ringan') $reasons[] = 'sepatu kamu masih cukup bersih';

if ($material === 'suede') $reasons[] = 'material suede butuh penanganan khusus';
elseif ($material === 'leather') $reasons[] = 'material kulit perlu perawatan ekstra';

if ($urgency === 'cepat') $reasons[] = 'kamu butuh cepat selesai';
if ($stain === 'jamur') $reasons[] = 'ada jamur yang perlu dibersihkan mendalam';
elseif ($stain === 'noda') $reasons[] = 'ada noda yang perlu treatment khusus';

$reasonText = implode(', ', $reasons);

echo json_encode([
    'success' => true,
    'best' => $best,
    'all' => $recommendations,
    'reason' => $reasonText ?: 'kebutuhan cleaning umum'
]);
