<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace yii\imagine;

// Loaded only in the isolated process that tests driver discovery.
function class_exists(string $class, bool $autoload = true): bool
{
    return !in_array($class, ['Imagick', 'Gmagick'], true) && \class_exists($class, $autoload);
}

function function_exists(string $function): bool
{
    return $function !== 'gd_info' && \function_exists($function);
}
