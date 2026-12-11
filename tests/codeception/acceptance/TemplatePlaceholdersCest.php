<?php

namespace wiki\acceptance;

use humhub\modules\wiki\models\WikiTemplate;
use PHPUnit\Framework\Assert;
use wiki\AcceptanceTester;

class TemplatePlaceholdersCest
{
    public function testEditExistingPlaceholders(AcceptanceTester $I)
    {
        $I->amAdmin();
        $I->enableModule(1, 'wiki');
        $template = new WikiTemplate([
            'contentcontainer_id' => $I->getFixtureSpace(0)->contentcontainer_id,
            'title' => 'Project report',
            'is_appendable' => true,
            'placeholders' => json_encode([['key' => 'project', 'description' => 'Project name', 'default' => 'Wiki']]),
            'appendable_content_placeholder' => json_encode([['key' => 'note', 'description' => 'Progress note', 'default' => 'Open']]),
        ]);
        $template->save();
        $route = '/wiki/template/edit';
        $params = ['id' => $template->id];
        $I->amOnSpace1($route, $params);

        $normal = '#placeholder-table tr[data-type="normal"]';
        $appendable = '#placeholder-table tr[data-type="appendable"]';
        $I->waitForText('Project name', 5, $normal);
        $I->moveMouseOver($normal . ' td');
        Assert::assertNotSame('wait', $I->executeJS("return getComputedStyle(document.querySelector('#placeholder-table td')).cursor"));
        Assert::assertSame('1', $I->executeJS("return getComputedStyle(document.querySelector('#placeholder-table')).opacity"));
        $I->see('Wiki', $normal);
        $I->see('Progress note', $appendable);
        $I->see('Open', $appendable);
        $I->click($normal . ' .remove-placeholder');
        $I->click('Save');
        $I->waitForElementVisible('.wiki-template-list');
        $I->amOnSpace1($route, $params);
        $I->waitForText('Progress note', 5, $appendable);
        $I->dontSeeElement($normal);
    }
}
