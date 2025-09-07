<?php
namespace jeyroik\interfaces\attributes;

use jeyroik\interfaces\IHaveAttributes;

interface IHaveUpdatedAt extends IHaveAttributes
{
    public const FIELD__UPDATED_AT = 'u_at';

    public function getUpdatedAt(): \DateTime;
}
