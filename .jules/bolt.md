## 2026-08-22 - Indexable lookup in-memory caching
**Learning:** Indexable metadata is queried multiple times per request by head renderers, schema builders, and sitemap generators. Adding runtime in-memory caching in `IndexableEngine` prevents redundant database queries and URL resolutions during single-request execution.
**Action:** Maintain in-memory caching for query-heavy data accessors during request lifecycles and invalidate cache on data mutations.

## 2026-08-23 - Exact redirect hash map index
**Learning:** Checking matching redirects on every incoming web request involved linear O(N) array scan over all registered redirect rules even for exact path matches. Using a hash map index keyed by trimmed URL path allows O(1) exact redirect lookup before falling back to regex evaluation.
**Action:** Use hash map indexes for static/exact matching before performing linear searches or regex evaluations on collection rules.

## 2026-08-24 - Hoisting default date formatting out of sitemap iteration loop
**Learning:** Calling date('c') inside a loop over thousands of sitemap URLs when individual items lack explicit `lastmod` timestamps causes repetitive date calculations and timezone/string formatting overhead. Hoisting the default date evaluation to execute once per sitemap generation yields ~50% speedup.
**Action:** Avoid executing redundant time or date formatting functions inside collection iteration loops when a single batch fallback value is appropriate.
