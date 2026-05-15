<?php

namespace martynchuk\yii2tree;

use Yii;
use yii\base\BootstrapInterface;

/**
 * Bootstrap class for the extension
 *
 * @author Yurii Martynchuk <yura@martynchuk.com>
 */
class Bootstrap implements BootstrapInterface
{
    /**
     * {@inheritdoc}
     */
    public function bootstrap($app)
    {
        if (!isset(Yii::$aliases['@martynchuk/yii2tree'])) {
            Yii::setAlias('@martynchuk/yii2tree', dirname(__DIR__));
        }
    }
}
