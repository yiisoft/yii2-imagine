<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yiiunit\imagine;

use Imagine\Image\ImageInterface;
use PHPUnit\Framework\Attributes\TestWith;
use Yii;
use yii\helpers\FileHelper;
use yii\imagine\Image;

abstract class AbstractImageTest extends TestCase
{
    protected const string DRIVER = '';
    private const string IMAGE = __DIR__ . '/data/large.jpg';
    private const string WATERMARK = __DIR__ . '/data/xparent.gif';

    /** @var string|array<array-key, string> */
    private readonly string|array $previousDriver;

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();
        $this->previousDriver = Image::$driver;
        Image::setImagine(null);
        Image::$driver = static::DRIVER;
    }

    #[\Override]
    protected function tearDown(): void
    {
        Image::setImagine(null);
        Image::$driver = $this->previousDriver;
        parent::tearDown();
    }

    private function saveAndCheckImage(ImageInterface $image): void
    {
        $directory = Yii::getAlias('@yiiunit/imagine/runtime');
        FileHelper::createDirectory($directory);
        $path = $directory . '/' . bin2hex(random_bytes(8)) . '.png';
        try {
            $image->save($path);
            self::assertFileExists($path);
        } finally {
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    public function testText(): void
    {
        if (!$this->isFontTestSupported()) {
            self::markTestSkipped('GD requires FreeType support to render text.');
        }

        $fontFile = Yii::getAlias('@yiiunit/imagine/data/GothamRnd-Light.otf');

        $img = Image::text(self::IMAGE, 'Yii-2 Image', $fontFile, [0, 0], [
            'size' => 12,
            'color' => '000'
        ]);

        $this->saveAndCheckImage($img);
    }

    public function testCrop(): void
    {
        $point = [20, 20];
        $img = Image::crop(self::IMAGE, 100, 100, $point);

        self::assertSame(100, $img->getSize()->getWidth());
        self::assertSame(100, $img->getSize()->getHeight());
    }

    public function testCropFromStream(): void
    {
        $stream = fopen(self::IMAGE, 'rb');
        self::assertIsResource($stream);
        try {
            $size = Image::crop($stream, 80, 60)->getSize();
            self::assertSame(80, $size->getWidth());
            self::assertSame(60, $size->getHeight());
        } finally {
            fclose($stream);
        }
    }

    public function testWatermark(): void
    {
        $img = Image::watermark(self::IMAGE, self::WATERMARK);
        $this->saveAndCheckImage($img);
    }

    public function testFrame(): void
    {
        $frameSize = 5;
        $original = Image::getImagine()->open(self::IMAGE);
        $originalSize = $original->getSize();
        $img = Image::frame(self::IMAGE, $frameSize, '666', 0);
        $size = $img->getSize();

        self::assertSame($originalSize->getWidth() + 2 * $frameSize, $size->getWidth());
        self::assertSame($originalSize->getHeight() + 2 * $frameSize, $size->getHeight());
    }

    #[TestWith([350, 180, 350, 180], 'exact aspect ratio')]
    #[TestWith([400, 100, 400, 100], 'horizontal padding')]
    #[TestWith([800, 800, 700, 360], 'prevent upscaling')]
    #[TestWith([120, 120, 120, 120], 'square')]
    #[TestWith([120, null, 120, 62], 'width only')]
    #[TestWith([null, 120, 234, 120], 'height only')]
    #[TestWith([700, 700, 700, 700, true], 'upscale square')]
    #[TestWith([840, null, 840, 432, true], 'upscale by width')]
    #[TestWith([null, 540, 1050, 540, true], 'upscale by height')]
    public function testThumbnail(
        ?int $width,
        ?int $height,
        int $expectedWidth,
        int $expectedHeight,
        bool $upscale = false
    ): void {
        $flags = $upscale ? ImageInterface::THUMBNAIL_FLAG_UPSCALE : 0;
        $outbound = $upscale
            ? Image::thumbnail(self::IMAGE, $width, $height, ImageInterface::THUMBNAIL_OUTBOUND | $flags)
            : Image::thumbnail(self::IMAGE, $width, $height);

        self::assertSame($expectedWidth, $outbound->getSize()->getWidth());
        self::assertSame($expectedHeight, $outbound->getSize()->getHeight());

        $size = Image::thumbnail(self::IMAGE, $width, $height, ImageInterface::THUMBNAIL_INSET | $flags)->getSize();
        self::assertSame($expectedWidth, $size->getWidth());
        self::assertSame($expectedHeight, $size->getHeight());
    }

    #[TestWith([800, 800, true, false, 700, 360], 'prevent upscaling')]
    #[TestWith([400, 180, true, false, 350, 180], 'constrain by height')]
    #[TestWith([350, 350, true, false, 350, 180], 'preserve aspect ratio')]
    #[TestWith([350, 350, false, false, 350, 350], 'exact dimensions')]
    #[TestWith([350, null, true, false, 350, 180], 'width only')]
    #[TestWith([null, 180, true, false, 350, 180], 'height only')]
    #[TestWith([800, 800, true, true, 800, 411], 'upscale')]
    public function testResize(
        ?int $width,
        ?int $height,
        bool $keepAspectRatio,
        bool $allowUpscaling,
        int $newWidth,
        int $newHeight
    ): void {
        $img = Image::resize(self::IMAGE, $width, $height, $keepAspectRatio, $allowUpscaling);

        self::assertSame($newWidth, $img->getSize()->getWidth());
        self::assertSame($newHeight, $img->getSize()->getHeight());
    }

    public function testShouldThrowExceptionOnDriverInvalidArgument(): void
    {
        Image::$driver = 'fake-driver';
        $this->expectException(\yii\base\InvalidConfigException::class);
        $this->expectExceptionMessage('Unknown driver: fake-driver');
        Image::getImagine();
    }

    public function testAutoRotatePreservesDimensionsWithoutOrientation(): void
    {
        $img = Image::thumbnail(self::IMAGE, 120, 80);
        $size = Image::autorotate($img)->getSize();
        self::assertSame(120, $size->getWidth());
        self::assertSame(80, $size->getHeight());
    }

    protected function isFontTestSupported(): bool
    {
        return true;
    }
}
