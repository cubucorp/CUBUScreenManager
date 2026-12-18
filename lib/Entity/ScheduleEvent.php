<?php
/*
 * Spring Signage Ltd - http://www.springsignage.com
 * Copyright (C) 2016 Spring Signage Ltd
 * (ScheduleEvent.php)
 */


namespace CUBU\Entity;

/**
 * Class ScheduleEvent
 * @package CUBU\Entity
 */
class ScheduleEvent
{
    public $fromDt;
    public $toDt;

    /**
     * ScheduleEvent constructor.
     * @param $fromDt
     * @param $toDt
     */
    public function __construct($fromDt, $toDt)
    {
        $this->fromDt = $fromDt;
        $this->toDt = $toDt;
    }

    /**
     * @return string
     */
    public function __toString()
    {
        return $this->fromDt . $this->toDt;
    }
}
