<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\imagine;

use Imagine\Image\Box;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use yii\base\InvalidConfigException;
use yii\base\InvalidArgumentException;
use yii\imagine\Image;

final class ImageValidationTest extends TestCase
{
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testNoAvailableDriver(): void
    {
        require __DIR__ . '/data/unavailable-drivers.php';

        Image::$driver = [Image::DRIVER_GMAGICK, Image::DRIVER_IMAGICK, Image::DRIVER_GD2];
        $this->expectException(InvalidConfigException::class);
        $this->expectExceptionMessage('Your system does not support any of these drivers: gmagick,imagick,gd2');
        Image::getImagine();
    }

    public function testClosedStreamIsRejected(): void
    {
        $stream = fopen('php://memory', 'rb');
        self::assertIsResource($stream);
        fclose($stream);

        $this->expectException(InvalidArgumentException::class);
        Image::crop($stream, 10, 10);
    }

    public function testCropRequiresBothCoordinates(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Image::crop('image.jpg', 10, 10, [0]);
    }

    public function testWatermarkRequiresBothCoordinates(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Image::watermark('image.jpg', 'watermark.png', [0]);
    }

    public function testTextRequiresBothCoordinates(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Image::text('image.jpg', 'Yii', 'font.otf', [0]);
    }

    public function testBoxRequiresAtLeastOneDimension(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Image::getBox(new Box(100, 50), null, null);
    }
}
