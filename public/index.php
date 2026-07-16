<?php
// build variant 4

require __DIR__ . '/../src/QuizRepository.php';

// reflected XSS: unescaped user input echoed back (intentional smell)
$q = $_GET['q'] ?? '';

echo "<h1>Quiz</h1>";
echo "<p>You searched for: " . $q . "</p>";
