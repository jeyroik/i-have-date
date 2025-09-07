<?php
namespace jeyroik\interfaces\attributes;

use DateTime;

interface IHaveNowDate
{
    public function getNowDateTime(): DateTime;
    public function getNowDateString(): string;
    public function getNowDateFormat(): string;
}
