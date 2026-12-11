<?php
/**
 * @link https://www.humhub.org/
 * @copyright Copyright (c) 2018 HumHub GmbH & Co. KG
 * @license https://www.humhub.com/licences
 */

use humhub\components\View;
use humhub\helpers\Html;
use humhub\modules\content\components\ContentContainerActiveRecord;
use humhub\modules\wiki\assets\Assets;
use humhub\modules\wiki\helpers\Helper;
use humhub\modules\wiki\helpers\Url;
use humhub\modules\wiki\models\DefaultSettings;
use humhub\modules\wiki\permissions\AdministerPages;
use humhub\modules\wiki\widgets\CategoryListView;
use humhub\modules\wiki\widgets\WikiContent;
use humhub\modules\wiki\widgets\WikiSearchForm;
use humhub\widgets\bootstrap\Button;

/* @var $this View */
/* @var $contentContainer ContentContainerActiveRecord */
/* @var $canCreate bool */

Assets::register($this);

$createPageTitle = Yii::t('WikiModule.base', 'Create page');
if (Helper::isEnterpriseTheme()) {
    $createPageTitle = Html::tag('span', $createPageTitle, ['class' => 'd-lg-none']);
}

$settings = new DefaultSettings(['contentContainer' => $contentContainer]);
$userSettings = Yii::$app->getModule('wiki')->settings->user();
$numberingEnabled = $userSettings?->get('overviewNumberingEnabled');
$editingEnabled = $userSettings?->get('wikiTreeEditingEnabled', false);
?>
<div class="panel panel-default">
    <div class="panel-body">
        <?php WikiContent::begin(['cssClass' => 'wiki-page-content']) ?>
        <div class="wiki-page-content-header clearfix">
            <h3><?= Html::encode($settings->module_label) ?></h3>
            <?= WikiSearchForm::widget(['contentContainer' => $contentContainer, 'cssClass' => 'float-start']) ?>
            <div class="wiki-page-content-header-actions">
                <?= Button::accent(Yii::t('WikiModule.base', 'Last edited'))->sm()->link(Url::toLastEdited($contentContainer))->cssClass(Helper::isEnterpriseTheme() ? 'd-lg-none' : '') ?>
                <?= Button::accent($createPageTitle)->icon('fa-plus')->sm()->link(Url::toWikiCreate($contentContainer))->visible($canCreate) ?>
                <?php if ($userSettings !== null): ?>
                    <span class="dropdown">
                        <button id="wiki-overview-options" type="button" class="btn btn-accent btn-sm dropdown-toggle"
                                data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-cog"></i> <?= Yii::t('WikiModule.base', 'Options') ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="wiki-overview-options">
                            <li>
                                <a class="dropdown-item toggle-numbering" href="<?= Url::current(['toggle-numbering']) ?>">
                                    <?= $numberingEnabled ? Yii::t('WikiModule.base', 'Disable Numbering') : Yii::t('WikiModule.base', 'Enable Numbering') ?>
                                </a>
                            </li>
                            <?php if ($contentContainer->can(AdministerPages::class)): ?>
                                <li>
                                    <a class="dropdown-item toggle-editing" href="<?= Url::current(['toggle-wiki-tree-editing']) ?>">
                                        <?= $editingEnabled ? Yii::t('WikiModule.base', 'Disable wiki tree editing') : Yii::t('WikiModule.base', 'Enable wiki tree editing') ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li>
                                <a class="dropdown-item manage-template" href="<?= Url::toWikiTemplateIndex($contentContainer) ?>">
                                    <?= Yii::t('WikiModule.base', 'Manage Templates') ?>
                                </a>
                            </li>
                        </ul>
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <?= CategoryListView::widget(['contentContainer' => $contentContainer]) ?>

        <?php WikiContent::end() ?>
    </div>
</div>
