<?php
require __DIR__ . '/lib.php';
start_page('Search');

// CWE-79: reflected XSS, the query is echoed back without escaping.
$q = $_GET['q'] ?? '';
echo "<form method='get'><input name='q' value='" . $q . "'><button>Search</button></form>";
echo '<p>Results for: ' . $q . '</p>';
echo '<p>No products found.</p>';

end_page();
