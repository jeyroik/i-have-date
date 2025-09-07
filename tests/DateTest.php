<?php

use jeyroik\components\attributes\THasCreatedAt;
use jeyroik\components\attributes\THasIdInt;
use jeyroik\components\attributes\THasIdString;
use jeyroik\interfaces\attributes\IHaveCreatedAt;
use jeyroik\interfaces\attributes\IHaveId;
use jeyroik\interfaces\attributes\IHaveIdInt;
use jeyroik\interfaces\attributes\IHaveIdString;
use jeyroik\interfaces\attributes\IHaveNowDate;
use jeyroik\tgb\components\attributes\THasNowDate;
use PHPUnit\Framework\TestCase;

class DateTest extends TestCase
{
    public function testCreatedAt()
    {
        $date = date('Y-m-d H:i:s');
        $class = new class ([
            IHaveCreatedAt::FIELD__CREATED_AT => $date
        ]) implements IHaveCreatedAt {
            use THasCreatedAt;
        };

        $this->assertInstanceOf(DateTime::class, $class->getCreatedAt());
        $this->assertEquals($date, $class->getCreatedAt()->format('Y-m-d H:i:s'));
    }

    public function testNowDate()
    {
        $class = new class implements IHaveNowDate {
            use THasNowDate;
        };

        $this->assertInstanceOf(DateTime::class, $class->getNowDateTime());
        $this->assertInstanceOf(date('Y-m-d H:i:s'), $class->getNowDateTime()->format('Y-m-d H:i:s'));
        $this->assertEquals(date('Y-m-d\TH:i:s.vP'), $class->getNowDateString());

        $class = new class implements IHaveNowDate {
            use THasNowDate;

            public function getNowDateFormat(): string
            {
                return 'Ymd';
            }
        };

        $this->assertEquals(date('Ymd'), $class->getNowDateString());
    }
}
