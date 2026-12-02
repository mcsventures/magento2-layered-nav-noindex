<?php
declare(strict_types=1);

namespace Mconnect\LayeredNavNoindex\Model;

/**
 * Decides from the query string alone whether a category page should be noindex.
 * The result depends only on the URL, so each full page cache entry carries the right robots value.
 */
class QueryInspector
{
    /**
     * Parameters that Magento full page cache (Magento\Framework\App\PageCache\Identifier)
     * and the stock Varnish VCL strip from the cache key. They must never change robots,
     * or a cached page could be served to the clean URL with the wrong value.
     */
    private const CACHE_STRIPPED = [
        'gad_source', 'gbraid', 'wbraid', '_gl', 'dclid', 'gclsrc', 'srsltid', 'msclkid',
        '_kx', 'gclid', 'cx', 'ie', 'cof', 'siteurl', 'zanpid', 'origin', 'fbclid',
        'mc_*', 'utm_*', '_bta_*',
    ];

    /**
     * @param array $query GET parameters
     * @param string[] $allowed
     * @param string[] $ignored
     * @param string[] $indexableAttributes
     * @param bool $noindexPagination
     * @return bool
     */
    public function shouldNoindex(
        array $query,
        array $allowed,
        array $ignored,
        array $indexableAttributes,
        bool $noindexPagination
    ): bool {
        $ignored = array_merge($ignored, self::CACHE_STRIPPED);
        $filters = [];

        foreach ($query as $name => $value) {
            $name = strtolower((string)$name);
            if ($this->matches($name, $ignored)) {
                continue;
            }
            if (in_array($name, $allowed, true)) {
                if ($name === 'p' && $noindexPagination && is_scalar($value) && (int)$value > 1) {
                    return true;
                }
                continue;
            }
            $filters[$name] = $value;
        }

        if (!$filters) {
            return false;
        }

        if (count($filters) === 1) {
            $name = (string)key($filters);
            $value = current($filters);
            if (in_array($name, $indexableAttributes, true)
                && is_scalar($value)
                && (string)$value !== ''
                && strpos((string)$value, ',') === false
            ) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param string $name
     * @param string[] $patterns exact names, or prefixes ending in *
     * @return bool
     */
    private function matches(string $name, array $patterns): bool
    {
        foreach ($patterns as $pattern) {
            if (substr($pattern, -1) === '*') {
                $prefix = substr($pattern, 0, -1);
                if ($prefix !== '' && strpos($name, $prefix) === 0) {
                    return true;
                }
            } elseif ($name === $pattern) {
                return true;
            }
        }
        return false;
    }
}
