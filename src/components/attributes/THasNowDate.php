<?php
namespace jeyroik\tgb\components\attributes;

use DateTime;

trait THasNowDate
{
    public function getNowDateTime(): DateTime
    {
        return new DateTime('now');
    }

    public function getNowDateString(): string
    {
        return date($this->getDateFormat());
    }

    public function getNowDateFormat(): string
    {
        return \DateTimeInterface::RFC3339_EXTENDED;
    }
}
