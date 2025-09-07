<?php

use jeyroik\components\attributes\THasCreatedAt;
use jeyroik\components\attributes\THasDeletedAt;
use jeyroik\interfaces\attributes\IHaveCreatedAt;
use jeyroik\interfaces\attributes\IHaveNowDate;
use jeyroik\components\attributes\THasNowDate;
use jeyroik\components\attributes\THasUpdatedAt;
use jeyroik\interfaces\attributes\IHaveDeletedAt;
use jeyroik\interfaces\attributes\IHaveUpdatedAt;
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

    public function testUpdatedAt()
    {
        $date = date('Y-m-d H:i:s');
        $class = new class ([
            IHaveUpdatedAt::FIELD__UPDATED_AT => $date
        ]) implements IHaveUpdatedAt {
            use THasUpdatedAt;
        };

        $this->assertInstanceOf(DateTime::class, $class->getUpdatedAt());
        $this->assertEquals($date, $class->getUpdatedAt()->format('Y-m-d H:i:s'));
    }

    public function testDeletedAt()
    {
        $date = date('Y-m-d H:i:s');
        $class = new class ([
            IHaveDeletedAt::FIELD__DELETED_AT => $date
        ]) implements IHaveDeletedAt {
            use THasDeletedAt;
        };

        $this->assertInstanceOf(DateTime::class, $class->getDeletedAt());
        $this->assertEquals($date, $class->getDeletedAt()->format('Y-m-d H:i:s'));
    }

    public function testNowDate()
    {
        $class = new class implements IHaveNowDate {
            use THasNowDate;
        };

        $this->assertInstanceOf(DateTime::class, $class->getNowDateTime());
        $this->assertEquals(date('Y-m-d H:i:s'), $class->getNowDateTime()->format('Y-m-d H:i:s'));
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
