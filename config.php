<?php
$host = 'localhost';
$dbName = 'club_member_db';
$username = 'root'; // Change if your instructor gave different credentials.
$password = '';     // Default XAMPP password is usually blank.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit("Database connection failed. Check config.php and make sure MySQL is running.");
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function page_header($title) {
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . h($title) . '</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 30px 16px;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6f8;
            color: #292f36;
        }
        .container {
            width: 100%;
            max-width: 1050px;
            margin: 0 auto;
            padding: 26px;
            background: #ffffff;
            border: 1px solid #e1e4e8;
            border-radius: 8px;
        }
        h1 { margin-top: 0; color: #303b4a; }
        p { line-height: 1.5; }
        .top-link, .button {
            display: inline-block;
            padding: 9px 14px;
            margin: 5px 3px 12px 0;
            border: 0;
            border-radius: 5px;
            background: #405f86;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }
        .top-link:hover, .button:hover { background: #304968; }
        .secondary { background: #747d87; }
        .secondary:hover { background: #5c646d; }
        .danger { background: #bd4545; }
        .danger:hover { background: #963535; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
            background: #fff;
        }
        th, td {
            border: 1px solid #dfe3e8;
            padding: 11px;
            text-align: left;
        }
        th { background: #edf0f4; color: #303b4a; }
        tr:nth-child(even) { background: #fafbfc; }
        .actions a { margin-right: 8px; white-space: nowrap; }
        a { color: #345d8a; }
        .form-group { margin-bottom: 15px; }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            max-width: 540px;
            padding: 10px;
            border: 1px solid #cbd1d8;
            border-radius: 5px;
            background: #fff;
            font-size: 15px;
        }
        input:focus, select:focus {
            outline: 2px solid #cbd9e8;
            border-color: #718eae;
        }
        .error {
            padding: 12px;
            margin: 12px 0;
            color: #842029;
            background: #f8d7da;
            border: 1px solid #f1aeb5;
            border-radius: 5px;
        }
        .details {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 12px;
            max-width: 700px;
        }
        .details strong { color: #303b4a; }
        @media (max-width: 760px) {
            .container { padding: 17px; overflow-x: auto; }
            table { min-width: 850px; }
            .details { grid-template-columns: 1fr; gap: 4px; }
        }
    </style>
</head>
<body>
<div class="container">';
}

function page_footer() {
    echo '</div></body></html>';
}

function get_valid_id($value) {
    if (!is_string($value) && !is_int($value)) {
        return false;
    }
    $value = (string)$value;
    if (!preg_match('/^[1-9][0-9]*$/', $value)) {
        return false;
    }
    return (int)$value;
}

function validate_member($data) {
    $errors = [];
    $fields = [
        'member_number' => ['Member number', 30],
        'full_name' => ['Full name', 100],
        'email' => ['Email', 100],
        'interest_group' => ['Interest group', 100]
    ];

    foreach ($fields as $field => $info) {
        if (!isset($data[$field]) || trim($data[$field]) === '') {
            $errors[] = $info[0] . ' is required.';
        } elseif (mb_strlen(trim($data[$field])) > $info[1]) {
            $errors[] = $info[0] . ' must not exceed ' . $info[1] . ' characters.';
        }
    }

    $email = trim($data['email'] ?? '');
    if ($email !== '' && mb_strlen($email) <= 100 && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    $level = (string)($data['membership_level'] ?? '');
    if (!in_array($level, ['1', '2', '3', '4'], true)) {
        $errors[] = 'Membership level must be a whole number from 1 to 4.';
    }

    return $errors;
}
?>