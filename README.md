a# CloudSentinel test: SAST passes, DAST must fail

**Intentionally vulnerable.** This repo exists only to check that CloudSentinel's DAST stage catches runtime vulnerabilities that static analysis does not see. Run it only inside the pipeline's local test environment. Never expose it publicly.

The server code is PHP. CloudSentinel's ML SAST covers Python and JavaScript, so SAST has nothing to analyse here and passes. The weaknesses only appear when the application runs, which is what DAST tests.

| CWE | Weakness | Page | How DAST sees it |
|---|---|---|---|
| CWE-89 | SQL injection | `/user.php?id=1` | SQL error text and changed results for injected input |
| CWE-79 | Reflected XSS | `/search.php?q=…` | Payload echoed back unescaped |
| CWE-79 | Stored XSS | `/guestbook.php` (POST) | Posted payload shown to the next visitor |
| CWE-78 | OS command injection | `/lookup.php?host=…` | Output of an injected command |
| CWE-22 | Path traversal | `/file.php?name=…` | `../` reaches files outside `files/` |iu
| CWE-601 | Open redirect | `/go.php?next=…` | `Location` header points to any site |
| CWE-352 | No CSRF protection | `/guestbook.php` forms | State-changing POST without a token |
| Passive | Missing security headers, cookie without HttpOnly/Secure/SameSite, `X-Powered-By` | every page | Response headers |

- Health check: `/health`. Port 8080. Runs as the non-root `www-data` user.
- Writable data (SQLite) is in `/tmp`, so it works with a read-only root filesystem.

Expected result: SAST, Dependency and IaC pass; DAST reports the findings above and the pipeline stops before Promote.
test1
