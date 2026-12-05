<?php
require __DIR__ . '/lib.php';
start_page('DNS lookup');

// CWE-78: OS command injection, the host is passed to a shell.
$host = $_GET['host'] ?? 'localhost';
$output = shell_exec('nslookup ' . $host . ' 2>&1');
echo '<pre>' . $output . '</pre>';
?>
<form method="get">
  <input name="host" value="localhost">
  <button>Look up</button>
</form>
<?php end_page();
