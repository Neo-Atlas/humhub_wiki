<?php

/**
 * @link https://www.humhub.org/
 * @copyright Copyright (c) 2017 HumHub GmbH & Co. KG
 * @license https://www.humhub.com/licences
 *
 */

return [
    'modules' => ['wiki'],
    'fixtures' => [
        'default',
        'wiki_template' => 'humhub\modules\wiki\tests\codeception\fixtures\WikiTemplateFixture',
        'wiki' => 'humhub\modules\wiki\tests\codeception\fixtures\WikiPageFixture',
    ],
];
