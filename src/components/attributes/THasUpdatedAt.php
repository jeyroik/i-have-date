<?php
namespace jeyroik\components\attributes;

use DateTime;
use jeyroik\components\THasAttributes;
use jeyroik\interfaces\attributes\IHaveUpdatedAt;

trait THasUpdatedAt
{
    use THasAttributes;

    public function getUpdatedAt(): DateTime
    {
        return new DateTime($this->getAttribute(IHaveUpdatedAt::FIELD__UPDATED_AT, 'now'));   
    }
}
