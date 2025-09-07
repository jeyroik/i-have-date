<?php
namespace jeyroik\components\attributes;

use DateTime;
use jeyroik\components\THasAttributes;
use jeyroik\interfaces\attributes\IHaveCreatedAt;

trait THasCreatedAt
{
    use THasAttributes;

    public function getCreatedAt(): DateTime
    {
        return new DateTime($this->getAttribute(IHaveCreatedAt::FIELD__CREATED_AT, 'now'));   
    }
}
