<?php
// INTENTIONALLY VULNERABLE test application for CloudSentinel's DAST stage.
// Never deploy it outside a local test environment.

// The container's root filesystem is read-only; everything writable lives in /tmp.
function db(): PDO
{
    $pdo = new PDO('sqlite:/tmp/dast-demo.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY, name TEXT, email TEXT, role TEXT)');
    $pdo->exec('CREATE TABLE IF NOT EXISTS messages (id INTEGER PRIMARY KEY, author TEXT, body TEXT)');
    if ((int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
        $pdo->exec("INSERT INTO users (name, email, role) VALUES
            ('alice', 'alice@example.test', 'user'),
            ('bob', 'bob@example.test', 'user'),
            ('admin', 'admin@example.test', 'admin')");
    }
    return $pdo;
}

// Session cookie without HttpOnly, Secure or SameSite (passive finding).
function start_page(string $title): void
{
    if (!isset($_COOKIE['demo_session'])) {
        setcookie('demo_session', bin2hex(random_bytes(8)));
    }
    echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>$title</title>";
    echo "<style>body{font-family:system-ui,sans-serif;max-width:760px;margin:40px auto;padding:0 16px}"
        . ".warn{background:#fee;border:1px solid #c33;padding:8px 12px;border-radius:6px}"
        . "nav a{margin-right:12px}</style><script src='/assets/ui.js' defer></script></head><body>";
    echo "<p class='warn'>Intentionally vulnerable demo for CloudSentinel DAST testing. Do not expose publicly.</p>";
    echo "<nav><a href='/'>Home</a><a href='/search.php?q=laptop'>Search</a><a href='/user.php?id=1'>User</a>"
        . "<a href='/file.php?name=readme.txt'>Files</a><a href='/lookup.php?host=localhost'>Lookup</a>"
        . "<a href='/guestbook.php'>Guestbook</a><a href='/go.php?next=/'>Redirect</a></nav><hr>";
    echo "<h1>$title</h1>";
}

function end_page(): void
{
    echo '</body></html>';
}
