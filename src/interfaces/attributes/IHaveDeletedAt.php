<?php
namespace jeyroik\interfaces\attributes;

use jeyroik\interfaces\IHaveAttributes;

interface IHaveDeletedAt extends IHaveAttributes
{
    public const FIELD__DELETED_AT = 'd_at';

    public function getDeletedAt(): \DateTime;
}
