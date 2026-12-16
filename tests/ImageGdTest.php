<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\imagine;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use yii\imagine\Image;

#[Group('gd')]
#[RequiresPhpExtension('gd')]
final class ImageGdTest extends AbstractImageTest
{
    protected const string DRIVER = Image::DRIVER_GD2;

    #[\Override]
    protected function isFontTestSupported(): bool
    {
        return gd_info()['FreeType Support'] ?? false;
    }
}
