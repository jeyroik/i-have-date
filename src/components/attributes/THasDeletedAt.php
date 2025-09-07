<?php
namespace jeyroik\components\attributes;

use DateTime;
use jeyroik\components\THasAttributes;
use jeyroik\interfaces\attributes\IHaveDeletedAt;

trait THasDeletedAt
{
    use THasAttributes;

    public function getDeletedAt(): DateTime
    {
        return new DateTime($this->getAttribute(IHaveDeletedAt::FIELD__DELETED_AT, 'now'));   
    }
}
