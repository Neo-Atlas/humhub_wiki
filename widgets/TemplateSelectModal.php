<?php

namespace humhub\modules\wiki\widgets;

use humhub\modules\content\components\ContentContainerActiveRecord;
use humhub\modules\wiki\models\WikiTemplate;
use humhub\widgets\modal\JsModal;

class TemplateSelectModal extends JsModal
{
    /**
     * @var ContentContainerActiveRecord
     */
    public $container;

    public $id = 'templateSelectModal';

    public function run()
    {
        $templates = WikiTemplate::find()
            ->where(['contentcontainer_id' => $this->container->contentcontainer_id])
            ->all();

        return $this->render('templateSelectModal', [
            'templates' => $templates,
        ]);
    }
}
