<?php

// Run only inside the separate demo stack started by demo.ps1.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../classes/DbContext.php';

$env = parse_ini_file(__DIR__ . '/../.env.demo', false, INI_SCANNER_RAW);
if (empty($env['DEMO_PASSWORD']) || empty($env['DB_PASSWORD']) ||
    $env['DB_PASSWORD'] !== getenv('DB_PASSWORD')) {
    throw new RuntimeException('Start the demo with demo.ps1 from the repository root.');
}

$db = new classes\DbContext(getenv('DB_HOST'), getenv('DB_NAME'), getenv('DB_USER'), getenv('DB_PASSWORD'));
$pdo = $db->pdo;
if ($pdo->query('SELECT 1 FROM users LIMIT 1')->fetchColumn()) {
    echo "Using the existing demo database. No accounts were changed.\n";
    exit;
}

// Keep the coursework relationships, using aliases and locally generated hashes.
$members = [
    2 => ['demo_critic', 'peas_2.png'],
    3 => ['demo_admin', 'peas_3_1749468680.png'],
    4 => ['demo_alex', null],
    5 => ['demo_sam', null],
    6 => ['demo_member', 'sunflower_6_1749468321.png'],
    9 => ['demo_iris', 'sunflower_9.png'],
    10 => ['demo_newcomer', null],
];

$pdo->beginTransaction();
try {
    // Triggers assign the User role, calculate film ratings and count likes.
    foreach ($members as $id => [$name, $avatar]) {
        $db->insert('users', [
            'UserId' => $id,
            'Username' => $name,
            'PasswordHash' => password_hash($env['DEMO_PASSWORD'], PASSWORD_DEFAULT),
            'ProfilePicture' => $avatar,
            'CreatedAt' => '2025-05-01 12:00:00',
        ]);
    }
    $db->insert('userroles', ['UserId' => 3, 'RoleID' => 2]);
    $pdo->exec(file_get_contents(__DIR__ . '/demo.sql'));
    $pdo->commit();
    echo "Loaded seven demo accounts and their coursework activity.\n";
} catch (Throwable $error) {
    $pdo->rollBack();
    throw $error;
}
