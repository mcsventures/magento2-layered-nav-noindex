# Changelog

## 1.0.0 (2026-12-09)
- First release.
- Set robots to `NOINDEX,FOLLOW` (or `NOINDEX,NOFOLLOW`) on category pages whose URL carries filter or sort parameters.
- Keep pagination (`p`) and tracking parameters (`utm_*`, `gclid`, `fbclid`, `msclkid` and the others Magento full page cache strips) from changing robots.
- Optional allow-list of attribute codes whose single-value filter pages stay indexable.
- Noindex quick search and advanced search result pages (on by default).
- Optional noindex for category pages 2 and later (off by default).
- Settings per store view under Stores > Configuration > M-Connect Media > Layered Navigation Noindex.
