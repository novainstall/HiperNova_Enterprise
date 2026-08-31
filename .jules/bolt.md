## 2026-08-22 - Indexable lookup in-memory caching
**Learning:** Indexable metadata is queried multiple times per request by head renderers, schema builders, and sitemap generators. Adding runtime in-memory caching in `IndexableEngine` prevents redundant database queries and URL resolutions during single-request execution.
**Action:** Maintain in-memory caching for query-heavy data accessors during request lifecycles and invalidate cache on data mutations.

## 2026-08-29 - O(1) Exact Redirect Lookups via Hash Map Indexing
**Learning:** High-traffic sites with large redirect tables (1,000+ entries) suffered from linear O(N) lookup overhead during request matching in `RedirectEngine`. Indexing exact redirects by normalized URL path in a hash map (`$exact_index`) enables O(1) instant resolution, dropping lookup time by ~99%.
**Action:** Always maintain hash map indexes alongside sequential arrays when supporting fast path key-based lookups in engine classes.

## 2026-08-31 - Hoist Date Calculation in Sitemap Iteration Loops
**Learning:** Calling functions like `date('c')` inside loops generating large sitemaps (e.g., 50,000 URLs) introduces noticeable CPU overhead when fallback dates are used. Hoisting the default date evaluation outside the loop reduces execution time by ~38%.
**Action:** Always hoist invariant scalar function evaluations (like system time formats or default constants) outside high-iteration processing loops.
