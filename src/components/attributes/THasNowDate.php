<?php
namespace jeyroik\components\attributes;

use DateTime;

trait THasNowDate
{
    public function getNowDateTime(): DateTime
    {
        return new DateTime('now');
    }

    public function getNowDateString(): string
    {
        return date($this->getNowDateFormat());
    }

    public function getNowDateFormat(): string
    {
        return \DateTimeInterface::RFC3339_EXTENDED;
    }
}
