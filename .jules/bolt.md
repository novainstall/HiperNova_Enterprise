## 2026-09-03 - O(1) Hash Map Indexing for Redirect Matching
**Learning:** `RedirectEngine::find_matching_redirect` iterates over all registered redirects using `foreach`. For exact URL matches, performing `trim()` and string comparisons in a loop creates O(N) runtime overhead on every request. Indexing exact redirects by normalized URI path in a hash map gives O(1) lookup speed for the common case without regex rules.
**Action:** When creating lookup engines in WordPress plugins, maintain an associative hash map index alongside indexed arrays for high-frequency request paths.
