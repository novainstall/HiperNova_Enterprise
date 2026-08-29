# Bolt's Journal - Critical Learnings

## 2026-08-29 - O(1) Hash Map Index for Redirect Path Matching
**Learning:** Linear scan `foreach` over redirect rules causes $O(N)$ execution time per incoming HTTP request when looking up exact match redirects. Maintaining an internal hash map indexed by normalized request path during redirect registration provides $O(1)$ lookup performance, reducing lookup overhead from ~292ms to ~0.13ms for 1000 requests over 2000 redirect rules.
**Action:** Always maintain dedicated associative array lookup tables for exact string key lookups in routing and redirect modules.
