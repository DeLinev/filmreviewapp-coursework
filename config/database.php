<?php
$Config[] = [
  'dbHost' => getenv('DB_HOST') ?: 'localhost',
  'dbName' => getenv('DB_NAME') ?: 'filmreviewapp',
  'dbUser' => getenv('DB_USER'),
  'dbPass' => getenv('DB_PASSWORD') ?: '',
];
