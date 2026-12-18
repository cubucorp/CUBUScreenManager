<?php

namespace CUBU\Listener\OnGettingDependencyFileSize;

use CUBU\Event\DependencyFileSizeEvent;
use CUBU\Factory\FontFactory;

class FontsListener
{
    /**
     * @var FontFactory
     */
    private $fontFactory;

    public function __construct(FontFactory $fontFactory)
    {
        $this->fontFactory = $fontFactory;
    }

    public function __invoke(DependencyFileSizeEvent $event)
    {
        $fontsSize = $this->fontFactory->getFontsSizeAndCount();
        $event->addResult([
            'SumSize' => $fontsSize['SumSize'],
            'type' => 'font',
            'count' => $fontsSize['totalCount']
        ]);
    }
}
