<?php

require_once __DIR__ . '/app/core/Database.php';

Database::connection();

echo 'Database connection successful.';
