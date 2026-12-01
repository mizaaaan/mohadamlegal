<?php
declare(strict_types=1);

const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_WINDOW_MINUTES = 15;

function current_user(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }
    $id = $_SESSION['user_id'] ?? null;
    $user = $id ? q_one('SELECT id, name, email FROM users WHERE id = ?', [$id]) : null;
    return $user;
}

function require_login(): void
{
    if (!current_user()) {
        $_SESSION['intended'] = $_SERVER['REQUEST_URI'] ?? '/admin';
        redirect(url('admin/login'));
    }
}

function too_many_attempts(): bool
{
    $since = date('Y-m-d H:i:s', time() - LOGIN_WINDOW_MINUTES * 60);
    $count = (int) q_value(
        'SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at > ?',
        [client_ip(), $since]
    );
    return $count >= LOGIN_MAX_ATTEMPTS;
}

function attempt_login(string $email, string $password): bool
{
    $user = q_one('SELECT * FROM users WHERE email = ?', [mb_strtolower(trim($email))]);
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        q('DELETE FROM login_attempts WHERE ip = ?', [client_ip()]);
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        }
        return true;
    }
    q('INSERT INTO login_attempts (ip, attempted_at) VALUES (?, ?)', [client_ip(), now()]);
    return false;
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
