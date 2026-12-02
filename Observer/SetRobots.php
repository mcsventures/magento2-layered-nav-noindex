<?php
declare(strict_types=1);

namespace Mconnect\LayeredNavNoindex\Observer;

use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\Page\Config as PageConfig;
use Mconnect\LayeredNavNoindex\Model\Config;
use Mconnect\LayeredNavNoindex\Model\QueryInspector;

/**
 * Runs on layout_generate_blocks_after, once all blocks have run _prepareLayout
 * and before the head is rendered, and sets the page robots meta.
 */
class SetRobots implements ObserverInterface
{
    private const CATEGORY_ACTION = 'catalog_category_view';
    private const SEARCH_ACTIONS = ['catalogsearch_result_index', 'catalogsearch_advanced_result'];

    /**
     * @var Config
     */
    private $config;

    /**
     * @var QueryInspector
     */
    private $inspector;

    /**
     * @var RequestInterface
     */
    private $request;

    /**
     * @var PageConfig
     */
    private $pageConfig;

    /**
     * @param Config $config
     * @param QueryInspector $inspector
     * @param RequestInterface $request
     * @param PageConfig $pageConfig
     */
    public function __construct(
        Config $config,
        QueryInspector $inspector,
        RequestInterface $request,
        PageConfig $pageConfig
    ) {
        $this->config = $config;
        $this->inspector = $inspector;
        $this->request = $request;
        $this->pageConfig = $pageConfig;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        $action = (string)$observer->getEvent()->getData('full_action_name');
        if ($action !== self::CATEGORY_ACTION && !in_array($action, self::SEARCH_ACTIONS, true)) {
            return;
        }
        if (!$this->config->isEnabled()) {
            return;
        }

        if ($action === self::CATEGORY_ACTION) {
            $query = $this->request instanceof HttpRequest ? $this->request->getQueryValue() : [];
            if (!is_array($query) || !$this->inspector->shouldNoindex(
                $query,
                $this->config->getAllowedParams(),
                $this->config->getIgnoredParams(),
                $this->config->getIndexableAttributes(),
                $this->config->isPaginationNoindex()
            )) {
                return;
            }
        } elseif (!$this->config->isSearchNoindex()) {
            return;
        }

        $robots = $this->config->getRobots();
        if ($this->isStricter($robots)) {
            return;
        }
        $this->pageConfig->setRobots($robots);
    }

    /**
     * Keep a stricter value that the page already has (for example NOINDEX,NOFOLLOW from the store default).
     *
     * @param string $robots
     * @return bool
     */
    private function isStricter(string $robots): bool
    {
        try {
            $current = strtoupper(str_replace(' ', '', (string)$this->pageConfig->getRobots()));
        } catch (\Exception $e) {
            return false;
        }
        return $robots === 'NOINDEX,FOLLOW' && $current === 'NOINDEX,NOFOLLOW';
    }
}
