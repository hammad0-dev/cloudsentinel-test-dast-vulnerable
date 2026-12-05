<?php
require __DIR__ . '/lib.php';
start_page('ShopLite (DAST demo)');
?>
<p>Each page below has one deliberate runtime vulnerability.</p>
<ul>
  <li><a href="/search.php?q=laptop">Search</a>: reflected XSS (CWE-79)</li>
  <li><a href="/user.php?id=1">User profile</a>: SQL injection (CWE-89)</li>
  <li><a href="/file.php?name=readme.txt">File viewer</a>: path traversal (CWE-22)</li>
  <li><a href="/lookup.php?host=localhost">DNS lookup</a>: OS command injection (CWE-78)</li>
  <li><a href="/guestbook.php">Guestbook</a>: stored XSS (CWE-79) and no CSRF token (CWE-352)</li>
  <li><a href="/go.php?next=/">Redirect</a>: open redirect (CWE-601)</li>
</ul>
<form action="/search.php" method="get">
  <input name="q" placeholder="Search products">
  <button>Search</button>
</form>
<form action="/user.php" method="get">
  <input name="id" placeholder="User id">
  <button>View user</button>
</form>
<?php end_page();
