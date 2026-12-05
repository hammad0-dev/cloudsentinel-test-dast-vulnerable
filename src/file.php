<?php
require __DIR__ . '/lib.php';
start_page('File viewer');

// CWE-22: path traversal, the name is appended to the folder without checks.
$name = $_GET['name'] ?? 'readme.txt';
$path = __DIR__ . '/files/' . $name;
if (is_file($path)) {
    echo '<pre>' . file_get_contents($path) . '</pre>';
} else {
    http_response_code(404);
    echo '<p>File not found: ' . htmlspecialchars($name) . '</p>';
}
?>
<form method="get">
  <input name="name" value="readme.txt">
  <button>Open</button>
</form>
<?php end_page();
