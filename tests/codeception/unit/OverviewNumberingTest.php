<?php
namespace humhub\modules\wiki\tests\unit;

use Codeception\Test\Unit;
use humhub\modules\wiki\widgets\PageListItemTitle;

class OverviewNumberingTest extends Unit
{
    public function testGenerateNumbering()
    {
        $widget = new PageListItemTitle();

        $this->assertSame('1', $widget->generateNumbering(0));
        $this->assertSame('1.1', $widget->generateNumbering(1));
        $this->assertSame('1.1.1', $widget->generateNumbering(2));
        $this->assertSame('2', $widget->generateNumbering(0));
        $this->assertSame('2.1', $widget->generateNumbering(1));
        $this->assertSame('1', (new PageListItemTitle())->generateNumbering(0));
    }
}
