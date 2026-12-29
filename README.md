# Magento 2 Layered Navigation Noindex

Free Magento 2 module from M-Connect Media. It marks filtered and sorted category pages, and search result pages, as `NOINDEX`, so the filtered copies of your categories drop out of search results and your real category and product pages are the ones that rank.

- Product page: [mconnectmedia.com/magento-2-layered-nav-noindex.html](https://www.mconnectmedia.com/magento-2-layered-nav-noindex.html)
- Background and how to check your store: [Magento layered navigation SEO](https://www.mconnectmedia.com/blog/magento-layered-navigation-seo/)

## The problem

Every filter in Magento layered navigation adds a query parameter to the category URL. So do the sort, limit and grid or list controls. One category with five filters, a few values each, three sort orders and three page sizes can produce thousands of URLs that all show the same products in a different order.

Layered navigation creates a new URL for every filter and sort combination, such as `?color=49&product_list_order=price&product_list_limit=36`. Search engines find these URLs through the filter links and can index thousands of near-identical copies of one category. Those copies compete with the real category page in search results. On large catalogs they also take up crawl time: Google still fetches a noindex page now and then, so noindex removes the copies from the index, and a `robots.txt` rule is the later step if crawl volume itself becomes a problem (see the note under What it does not do).

Magento sends the same robots value (by default `INDEX,FOLLOW`) on all of these URLs. Nothing in a default install tells a crawler that the filtered copies should stay out of the index.

## What this module does

On category pages (`catalog_category_view`):

- If the URL has any query parameter other than the allowed ones, the page gets the robots value you choose: `NOINDEX,FOLLOW` (default) or `NOINDEX,NOFOLLOW`.
- `p` (pagination) is allowed by default, so `?p=2` stays indexable.
- Filter parameters, attribute codes, `price`, `product_list_order`, `product_list_dir`, `product_list_limit` and `product_list_mode` all count as filters.
- Tracking parameters never change robots. The default list is `utm_source, utm_medium, utm_campaign, utm_term, utm_content, gclid, fbclid, msclkid`, and you can add more. A trailing `*` matches a prefix, for example `utm_*`.
- You can list attribute codes (for example `color,manufacturer`) whose pages stay indexable when they are the only filter and have one value. `?color=49` stays indexable, `?color=49&product_list_order=price` does not.

Also:

- Quick search and advanced search result pages (`catalogsearch_result_index`, `catalogsearch_advanced_result`) get the same robots value. On by default.
- Category pages 2 and later (`p` greater than 1) can be set to noindex too. Off by default, because paginated pages help crawlers reach the products deeper in a category.

With `NOINDEX,FOLLOW`, crawlers still follow the product links on a filtered page, so products stay reachable.

The module adds one observer on `layout_generate_blocks_after` and only calls `Magento\Framework\View\Page\Config::setRobots()`. It works on Luma, Hyva and any theme that prints the standard robots meta tag. If the store default robots is already `NOINDEX,NOFOLLOW`, the module leaves it as it is.

### Full page cache and Varnish

The robots value depends only on the URL query string. Magento built-in full page cache builds its cache key from the full request URI, including the query string (see `Magento\Framework\App\PageCache\Identifier::getValue()`). So `/shoes.html` and `/shoes.html?color=49` are cached as two separate pages, each with its own robots tag.

Magento removes some tracking parameters from that cache key: `utm_*`, `gclid`, `fbclid`, `msclkid`, `mc_*`, `_gl`, `gad_source`, `gbraid`, `wbraid`, `dclid`, `gclsrc`, `srsltid`, `_kx`, `cx`, `ie`, `cof`, `siteurl`, `zanpid`, `origin` and `_bta_*`. The stock Varnish VCL strips the same list. The module always ignores these parameters, even if you remove them from the setting, so a cached page can never carry the wrong robots value to the clean URL. Custom Varnish configs that strip more tracking parameters are also fine, as long as you add those parameters to the Ignored Parameters setting.

## What it does not do

- It does not change canonical tags. Turn on Magento's own setting at Stores > Configuration > Catalog > Catalog > Search Engine Optimization > Use Canonical Link Meta Tag For Categories (`catalog/seo/category_canonical_tag`). Canonical and noindex work well together on filter pages.
- It does not change `robots.txt`. Check yours at Content > Design > Configuration > (store view) > Search Engine Robots. A `Disallow` rule stops crawlers from fetching a page at all, which also means they never see its noindex tag. Do not block filter URLs in `robots.txt` if you want them dropped from the index.
- It does not remove pages that are already indexed straight away. Search engines drop them after they crawl the page again and see the new tag.
- It does not touch product pages, CMS pages or headless (GraphQL) storefronts. A PWA or headless front end sets its own meta tags.
- Filter modules that use path-based URLs (for example `/shoes/color-red.html` with no query string) are not detected. The module only reads query parameters.
- If another SEO extension sets robots later in the page render, its value wins.

## Settings

Stores > Configuration > M-Connect Media > Layered Navigation Noindex. All settings work per store view.

| Setting | Config path | Default |
|---|---|---|
| Enabled | `mconnect_layered_nav_noindex/general/enabled` | `1` |
| Robots Value | `mconnect_layered_nav_noindex/general/robots` | `NOINDEX,FOLLOW` |
| Allowed Parameters | `mconnect_layered_nav_noindex/general/allowed_params` | `p` |
| Ignored Parameters | `mconnect_layered_nav_noindex/general/ignored_params` | `utm_source,utm_medium,utm_campaign,utm_term,utm_content,gclid,fbclid,msclkid` |
| Indexable Attribute Filters | `mconnect_layered_nav_noindex/general/indexable_attributes` | empty |
| Noindex Search Results | `mconnect_layered_nav_noindex/search/noindex` | `1` |
| Noindex Page 2 and Later | `mconnect_layered_nav_noindex/pagination/noindex` | `0` |

With Enabled set to No, the module changes nothing on any page.

## Requirements

| | |
|---|---|
| Magento | Open Source or Adobe Commerce 2.4.4 or later |
| Tested on | 2.4.8 and 2.4.9 |
| PHP | 7.4 or later (any version your Magento release supports) |
| Themes | Luma, Hyva, or any theme using the standard page head |

<!-- mcm-screenshots:start -->
## Video guide

[![Layered Nav Noindex for Magento 2 video guide](docs/guide-poster.jpg)](docs/guide.mp4)

Click the image to watch the video guide (MP4).

## Screenshots

![Layered Nav Noindex for Magento 2: Filtered and sorted category pages get NOINDEX](docs/filtered-noindex.png)
*Filtered and sorted category pages get NOINDEX* The plain category URL stays INDEX,FOLLOW. The same category with a color filter, two filters or a sort order gets NOINDEX,FOLLOW, so search engines skip the thousands of filter combinations but still follow product links.

![Layered Nav Noindex for Magento 2: The robots tag in the page head](docs/page-source.png)
*The robots tag in the page head* This is the head of the real filtered page, women/tops-women.html?color=50. The module only changes the robots meta tag. Title and content stay as they are.

![Layered Nav Noindex for Magento 2: Pagination and tracking links stay indexable](docs/kept-indexable.png)
*Pagination and tracking links stay indexable* Page 2 of a category and links with utm or gclid tracking tags keep INDEX,FOLLOW, so ad and newsletter traffic does not change how the page is indexed. Search result pages get NOINDEX.

![Layered Nav Noindex for Magento 2: Settings](docs/settings.png)
*Settings* Pick the robots value, the parameters that keep a page indexable, the tracking parameters to ignore, and single filters you want indexed, such as color. Each store view can have its own values.

![Layered Nav Noindex for Magento 2, step by step](docs/flow.gif)

<!-- mcm-screenshots:end -->

## Install with Composer

```bash
composer config repositories.magento2-layered-nav-noindex vcs https://github.com/mcsventures/magento2-layered-nav-noindex
composer require mconnect/module-layered-nav-noindex:^1.0
bin/magento module:enable Mconnect_LayeredNavNoindex
bin/magento setup:upgrade
bin/magento setup:di:compile        # production mode only
bin/magento cache:flush
```

## Install manually

Copy the repository contents to `app/code/Mconnect/LayeredNavNoindex`, then run the same `bin/magento` commands as above.

## Check that it works

Replace the domain and category URL with yours. A clean category page keeps the store default:

```bash
curl -s https://your-store.com/women/tops-women.html | grep -i '<meta name="robots"'
```

It prints `INDEX,FOLLOW` (or your store default). Now add a filter or sort parameter:

```bash
curl -s "https://your-store.com/women/tops-women.html?product_list_order=price" | grep -i '<meta name="robots"'
```

It prints `NOINDEX,FOLLOW`. A tracking parameter alone does not change it:

```bash
curl -s "https://your-store.com/women/tops-women.html?utm_source=newsletter" | grep -i '<meta name="robots"'
```

It prints the store default again. Search results:

```bash
curl -s "https://your-store.com/catalogsearch/result/?q=shirt" | grep -i '<meta name="robots"'
```

It prints `NOINDEX,FOLLOW`.

## Uninstall

```bash
bin/magento module:disable Mconnect_LayeredNavNoindex
composer remove mconnect/module-layered-nav-noindex
bin/magento setup:upgrade
bin/magento cache:flush
```

## Need help with your store?

This module is free under the MIT license and comes without warranty. Report problems in [GitHub issues](https://github.com/mcsventures/magento2-layered-nav-noindex/issues).

Keeping filter pages out of the index is one part of catalog SEO. Page speed and clean code matter as much. Our team can check both with a [Magento speed optimization](https://www.mconnectmedia.com/magento-speed-optimization) project or a [Magento code audit](https://www.mconnectmedia.com/magento-code-audit). For more SEO control, see our paid extensions [SEO Optimization](https://www.mconnectmedia.com/seo-optimization.html) and [Advance Rich Snippets](https://www.mconnectmedia.com/advance-rich-snippets-m2.html). For anything else, [contact us](https://www.mconnectmedia.com/contact).

For ongoing help, see our [Magento support plans](https://www.mconnectmedia.com/magento-support-services). If your store needs filter or SEO rules this module doesn't have, our [Magento module development](https://www.mconnectmedia.com/magento-module-development) team builds them.

## Related data

If you want to see how much of your own traffic is crawlers, the script and the counts from our servers are in [store-crawler-data](https://github.com/mcsventures/store-crawler-data).

## More free extensions from M-Connect Media

- Payflow Guard: [GitHub](https://github.com/mcsventures/magento2-payflow-guard), [product page](https://www.mconnectmedia.com/magento-2-payflow-guard.html)
- Store Health Check: [GitHub](https://github.com/mcsventures/magento2-store-health-check), [product page](https://www.mconnectmedia.com/magento-2-store-health-check.html)
- Spam Registration Blocker: [GitHub](https://github.com/mcsventures/magento2-spam-registration-blocker), [product page](https://www.mconnectmedia.com/magento-2-spam-registration-blocker.html)
- Admin Login Alert: [GitHub](https://github.com/mcsventures/magento2-admin-login-alert), [product page](https://www.mconnectmedia.com/magento-2-admin-login-alert.html)
- Cron Watchdog: [GitHub](https://github.com/mcsventures/magento2-cron-watchdog), [product page](https://www.mconnectmedia.com/magento-2-cron-watchdog.html)
- Security Headers: [GitHub](https://github.com/mcsventures/magento2-security-headers), [product page](https://www.mconnectmedia.com/magento-2-security-headers.html)
- Log and DB Cleaner: [GitHub](https://github.com/mcsventures/magento2-log-db-cleaner), [product page](https://www.mconnectmedia.com/magento-2-log-db-cleaner.html)

- CMS Script Watch: [GitHub](https://github.com/mcsventures/magento2-cms-script-watch) | [Product page](https://www.mconnectmedia.com/magento-2-cms-script-watch.html)

- Admin Account Alert: [GitHub](https://github.com/mcsventures/magento2-admin-account-alert) | [Product page](https://www.mconnectmedia.com/magento-2-admin-account-alert.html)

- CSP Report Collector: [GitHub](https://github.com/mcsventures/magento2-csp-report-collector) | [Product page](https://www.mconnectmedia.com/magento-2-csp-report-collector.html)

- Failed Payment Log: [GitHub](https://github.com/mcsventures/magento2-failed-payment-log) | [Product page](https://www.mconnectmedia.com/magento-2-failed-payment-log.html)

- Pending Order Cancel: [GitHub](https://github.com/mcsventures/magento2-pending-order-cancel) | [Product page](https://www.mconnectmedia.com/magento-2-pending-order-cancel.html)

- Email Log: [GitHub](https://github.com/mcsventures/magento2-email-log) | [Product page](https://www.mconnectmedia.com/magento-2-email-log.html)

- CMS Revision History: [GitHub](https://github.com/mcsventures/magento2-cms-revision-history) | [Product page](https://www.mconnectmedia.com/magento-2-cms-revision-history.html)

- Low Stock Digest: [GitHub](https://github.com/mcsventures/magento2-low-stock-digest) | [Product page](https://www.mconnectmedia.com/magento-2-low-stock-digest.html)

- Guest Cart Guard: [GitHub](https://github.com/mcsventures/magento2-guest-cart-guard) | [Product page](https://www.mconnectmedia.com/magento-2-guest-cart-guard.html)

- Admin Action Log: [GitHub](https://github.com/mcsventures/magento2-admin-action-log) | [Product page](https://www.mconnectmedia.com/magento-2-admin-action-log.html)

- Admin Session Manager: [GitHub](https://github.com/mcsventures/magento2-admin-session-manager) | [Product page](https://www.mconnectmedia.com/magento-2-admin-session-manager.html)

- Category Mass Assign: [GitHub](https://github.com/mcsventures/magento2-category-mass-assign) | [Product page](https://www.mconnectmedia.com/magento-2-category-mass-assign.html)

- Order Fraud Hold: [GitHub](https://github.com/mcsventures/magento2-order-fraud-hold) | [Product page](https://www.mconnectmedia.com/magento-2-order-fraud-hold.html)

- Guest Coupon Limit: [GitHub](https://github.com/mcsventures/magento2-guest-coupon-limit) | [Product page](https://www.mconnectmedia.com/magento-2-guest-coupon-limit.html)

- Order Comment Author: [GitHub](https://github.com/mcsventures/magento2-order-comment-author) | [Product page](https://www.mconnectmedia.com/magento-2-order-comment-author.html)

- Group Minimum Order: [GitHub](https://github.com/mcsventures/magento2-group-minimum-order) | [Product page](https://www.mconnectmedia.com/magento-2-group-minimum-order.html)

- Salable Qty Fixer: [GitHub](https://github.com/mcsventures/magento2-salable-qty-fixer) | [Product page](https://www.mconnectmedia.com/magento-2-salable-qty-fixer.html)

- Promo Mass Actions: [GitHub](https://github.com/mcsventures/magento2-promo-mass-actions) | [Product page](https://www.mconnectmedia.com/magento-2-promo-mass-actions.html)

All our Magento 2 extensions: https://www.mconnectmedia.com/magento-2-extensions.html

## License

MIT. See [LICENSE](LICENSE).
