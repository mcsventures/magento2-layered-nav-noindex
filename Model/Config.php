<?php
declare(strict_types=1);

namespace Mconnect\LayeredNavNoindex\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    private const XML_ENABLED = 'mconnect_layered_nav_noindex/general/enabled';
    private const XML_ROBOTS = 'mconnect_layered_nav_noindex/general/robots';
    private const XML_ALLOWED = 'mconnect_layered_nav_noindex/general/allowed_params';
    private const XML_IGNORED = 'mconnect_layered_nav_noindex/general/ignored_params';
    private const XML_INDEXABLE = 'mconnect_layered_nav_noindex/general/indexable_attributes';
    private const XML_SEARCH = 'mconnect_layered_nav_noindex/search/noindex';
    private const XML_PAGINATION = 'mconnect_layered_nav_noindex/pagination/noindex';

    private const ROBOTS_VALUES = ['NOINDEX,FOLLOW', 'NOINDEX,NOFOLLOW'];

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_ENABLED, ScopeInterface::SCOPE_STORE);
    }

    public function getRobots(): string
    {
        $value = strtoupper(str_replace(' ', '', (string)$this->scopeConfig->getValue(
            self::XML_ROBOTS,
            ScopeInterface::SCOPE_STORE
        )));
        return in_array($value, self::ROBOTS_VALUES, true) ? $value : self::ROBOTS_VALUES[0];
    }

    /**
     * @return string[]
     */
    public function getAllowedParams(): array
    {
        return $this->getList(self::XML_ALLOWED);
    }

    /**
     * @return string[]
     */
    public function getIgnoredParams(): array
    {
        return $this->getList(self::XML_IGNORED);
    }

    /**
     * @return string[]
     */
    public function getIndexableAttributes(): array
    {
        return $this->getList(self::XML_INDEXABLE);
    }

    public function isSearchNoindex(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_SEARCH, ScopeInterface::SCOPE_STORE);
    }

    public function isPaginationNoindex(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PAGINATION, ScopeInterface::SCOPE_STORE);
    }

    /**
     * @param string $path
     * @return string[]
     */
    private function getList(string $path): array
    {
        $raw = (string)$this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE);
        $items = preg_split('/[\s,]+/', strtolower($raw), -1, PREG_SPLIT_NO_EMPTY);
        return $items === false ? [] : array_values(array_unique($items));
    }
}
