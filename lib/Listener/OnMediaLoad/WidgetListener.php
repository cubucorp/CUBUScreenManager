<?php


namespace CUBU\Listener\OnMediaLoad;

use CUBU\Event\MediaFullLoadEvent;
use CUBU\Factory\WidgetFactory;

class WidgetListener
{
    /**
     * @var WidgetFactory
     */
    private $widgetFactory;

    public function __construct(WidgetFactory $widgetFactory)
    {
        $this->widgetFactory = $widgetFactory;
    }

    public function __invoke(MediaFullLoadEvent $event)
    {
        $media = $event->getMedia();

        $media->widgets = $this->widgetFactory->getByMediaId($media->mediaId);
    }
}
