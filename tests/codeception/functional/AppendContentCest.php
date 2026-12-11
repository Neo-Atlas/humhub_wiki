<?php

namespace wiki\functional;

use humhub\modules\space\models\Space;
use wiki\FunctionalTester;

class AppendContentCest
{
    public function testAppendContent(FunctionalTester $I)
    {
        $space = $I->loginBySpaceUserGroup(Space::USERGROUP_ADMIN);
        $I->enableModule($space->guid, 'wiki');
        $page = $I->createWiki($space, 'Append test', 'Original content');
        $page->updateAttributes(['is_appendable' => 1]);

        $I->amOnSpace($space->guid, '/wiki/page/view', ['id' => $page->id, 'title' => $page->title]);
        $I->click('a.append-content');
        $I->seeResponseCodeIs(200);
        $I->seeElement('#wikiLinkModal');
        $I->fillField('PageAppendForm[content]', 'Appended content');
        $I->click('#append-save-button');

        $I->see('Original content', '#wiki-page-richtext');
        $I->see('Appended content', '#wiki-page-richtext');
    }
}
