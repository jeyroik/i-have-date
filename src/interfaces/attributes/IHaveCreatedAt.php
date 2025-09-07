<?php
namespace jeyroik\interfaces\attributes;

use jeyroik\interfaces\IHaveAttributes;

interface IHaveCreatedAt extends IHaveAttributes
{
    public const FIELD__CREATED_AT = 'c_at';

    public function getCreatedAt(): \DateTime;
}
