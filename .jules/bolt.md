## 2026-08-22 - Indexable lookup in-memory caching
**Learning:** Indexable metadata is queried multiple times per request by head renderers, schema builders, and sitemap generators. Adding runtime in-memory caching in `IndexableEngine` prevents redundant database queries and URL resolutions during single-request execution.
**Action:** Maintain in-memory caching for query-heavy data accessors during request lifecycles and invalidate cache on data mutations.

## 2026-08-26 - Exact redirect hash map index
**Learning:** When matching incoming requests against redirect tables in `RedirectEngine`, iterating sequentially through an array of redirects scales linearly O(N). Maintaining an indexed hash map keyed by normalized source URL enables O(1) constant time lookup for exact match redirects.
**Action:** Store exact match redirects in a dedicated hash map array keyed by normalized source path to bypass array iteration on incoming HTTP requests.

## 2026-08-27 - Fast-path check for plain text sanitization
**Learning:** Bulk string sanitization routines (e.g. `SecurityManager::sanitize_text` called during `sanitize_array`) spent significant CPU time running regexes and DOM tag strippers on strings without any HTML markup. Checking `strpos($text, '<') === false` as a fast path skips regex and `strip_tags` processing, resulting in a ~7x-10x performance improvement for plain text strings.
**Action:** Implement fast-path character checks (such as checking for `<`) before performing regex-based HTML/script sanitization on input text.
