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

#[Group('imagick')]
#[RequiresPhpExtension('imagick')]
final class ImageImagickTest extends AbstractImageTest
{
    protected const string DRIVER = Image::DRIVER_IMAGICK;
}
