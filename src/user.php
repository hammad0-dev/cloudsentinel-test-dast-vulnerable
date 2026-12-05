<?php
require __DIR__ . '/lib.php';
start_page('User profile');

// CWE-89: SQL injection, the id is concatenated into the query and
// database errors are shown to the client.
$id = $_GET['id'] ?? '1';
try {
    $rows = db()->query('SELECT id, name, email, role FROM users WHERE id = ' . $id)->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) {
        echo '<p>No user found.</p>';
    }
    foreach ($rows as $row) {
        echo '<p>#' . $row['id'] . ' ' . $row['name'] . ' (' . $row['email'] . ', ' . $row['role'] . ')</p>';
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo '<pre>Database error: ' . $e->getMessage() . "\nQuery: SELECT id, name, email, role FROM users WHERE id = " . $id . '</pre>';
}
?>
<form method="get">
  <input name="id" value="1">
  <button>View user</button>
</form>
<?php end_page();
