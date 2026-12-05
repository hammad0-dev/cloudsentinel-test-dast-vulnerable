<?php
// CWE-601: open redirect, any URL in "next" is followed.
$next = $_GET['next'] ?? '/';
header('Location: ' . $next, true, 302);
echo 'Redirecting to ' . htmlspecialchars($next);
