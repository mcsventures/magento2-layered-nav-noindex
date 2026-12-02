<?php
declare(strict_types=1);

namespace Mconnect\LayeredNavNoindex\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Robots implements OptionSourceInterface
{
    /**
     * @return array
     */
    public function toOptionArray()
    {
        return [
            ['value' => 'NOINDEX,FOLLOW', 'label' => 'NOINDEX,FOLLOW'],
            ['value' => 'NOINDEX,NOFOLLOW', 'label' => 'NOINDEX,NOFOLLOW'],
        ];
    }
}
