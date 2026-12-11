<?php

namespace wiki\functional;

use humhub\modules\space\models\Space;
use humhub\modules\wiki\models\WikiTemplate;
use PHPUnit\Framework\Assert;
use wiki\FunctionalTester;

class TemplateCrudCest
{
    private Space $space;

    public function _before(FunctionalTester $I)
    {
        $this->space = $I->loginBySpaceUserGroup(Space::USERGROUP_ADMIN);
        $I->enableModule($this->space->guid, 'wiki');
    }

    public function testCreateTemplate(FunctionalTester $I)
    {
        $I->amOnSpace($this->space->guid, '/wiki/template/index');
        $I->see('Manage Templates');
        $I->click('Create Template');
        $I->fillField('WikiTemplate[title]', 'First Template');
        $I->fillField('WikiTemplate[content]', 'Content of First Template');
        $I->click('Save');
        $I->see('Manage Templates');
        $I->see('First Template', '.wiki-template-list');
    }

    public function testEditTemplate(FunctionalTester $I)
    {
        $template = $this->createTemplate();
        $I->amOnSpace($this->space->guid, '/wiki/template/index');
        $I->click('a.edit-template');
        $I->fillField('WikiTemplate[title]', 'Edited First Template');
        $I->fillField('WikiTemplate[content]', 'Edited content');
        $I->click('Save');
        $I->see('Edited First Template', '.wiki-template-list');
        $I->seeRecord(WikiTemplate::class, ['id' => $template->id, 'content' => 'Edited content']);
    }

    public function testGetTemplateContentApi(FunctionalTester $I)
    {
        $template = $this->createTemplate();
        $I->amOnSpace($this->space->guid, '/wiki/template/get-template-content', ['id' => $template->id]);
        $I->seeResponseCodeIs(200);
        $response = json_decode($I->grabPageSource(), true, flags: JSON_THROW_ON_ERROR);
        Assert::assertTrue($response['success']);
        Assert::assertSame($template->content, $response['content']);
    }

    public function testDeleteTemplate(FunctionalTester $I)
    {
        $template = $this->createTemplate();
        $I->amOnSpace($this->space->guid, '/wiki/template/index');
        $I->see($template->title, '.wiki-template-list');
        $I->click('a.delete-template');
        $I->see('Manage Templates');
        $I->dontSee($template->title, '.wiki-template-list');
        $I->dontSeeRecord(WikiTemplate::class, ['id' => $template->id]);
    }

    private function createTemplate(): WikiTemplate
    {
        $template = new WikiTemplate([
            'contentcontainer_id' => $this->space->contentcontainer_id,
            'title' => 'First Template',
            'content' => "First line\nSecond line",
        ]);
        Assert::assertTrue($template->save());

        return $template;
    }
}
