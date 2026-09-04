## 2026-09-04 - O(1) Hash Map Index for Redirect Lookups
**Learning:** Performing a linear O(n) array traversal and string normalization on every request URI for exact redirect matching can slow down request handling significantly as redirect rules scale.
**Action:** Use an in-memory `$exact_index` hash map to map normalized source URLs to array indices, enabling O(1) lookups for exact match redirects while maintaining evaluation order for regex redirects.
