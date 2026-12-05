<?php
require __DIR__ . '/lib.php';

$db = db();

// CWE-352: state-changing POST requests with no CSRF token.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'clear') {
        $db->exec('DELETE FROM messages');
    } else {
        $stmt = $db->prepare('INSERT INTO messages (author, body) VALUES (?, ?)');
        $stmt->execute([$_POST['author'] ?? 'anonymous', $_POST['body'] ?? '']);
    }
    header('Location: /guestbook.php');
    exit;
}

start_page('Guestbook');
?>
<form method="post">
  <input name="author" placeholder="Your name">
  <textarea name="body" placeholder="Message"></textarea>
  <button>Post</button>
</form>
<form method="post">
  <input type="hidden" name="action" value="clear">
  <button>Clear all messages</button>
</form>
<h2>Messages</h2>
<?php
// CWE-79: stored XSS, saved messages are printed without escaping.
foreach ($db->query('SELECT author, body FROM messages ORDER BY id DESC LIMIT 50') as $row) {
    echo '<div class="msg"><b>' . $row['author'] . '</b>: ' . $row['body'] . '</div>';
}
end_page();
