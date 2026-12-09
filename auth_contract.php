<?php
declare(strict_types=1);

function internshipDatabase(): mysqli {
    $host = getenv('INTERNSHIP_DB_HOST') ?: '127.0.0.1';
    $user = getenv('INTERNSHIP_DB_USER');
    $password = getenv('INTERNSHIP_DB_PASSWORD');
    if (!$user || $password === false || $password === '') {
        throw new RuntimeException('Local demo database configuration missing.');
    }
    try {
        $db = new mysqli($host, $user, $password, 'stage');
        $db->set_charset('utf8mb4');
        return $db;
    } catch (mysqli_sql_exception $e) {
        throw new RuntimeException('Local demo database unavailable.');
    }
}

function verifyInternshipAccount(mysqli $db, string $username, string $password, array $roles): ?string {
    if ($username === '' || strlen($username)>254 || $password==='' || strlen($password)>256) return null;
    $stmt = $db->prepare('SELECT role, mot_de_pass FROM compte WHERE Nom_d_utilisateur = ? LIMIT 2');
    try {
        $stmt->bind_param('s',$username);
        $stmt->execute();
        $result=$stmt->get_result();
        if ($result->num_rows !== 1) return null;
        $account=$result->fetch_assoc();
        if (!in_array($account['role'],$roles,true) || !password_verify($password,$account['mot_de_pass'])) return null;
        return $account['role'];
    } finally { $stmt->close(); }
}
