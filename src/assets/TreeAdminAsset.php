<?php

namespace martynchuk\yii2tree\assets;

use yii\web\AssetBundle;
use yii\web\YiiAsset;

/**
 * Assets for category tree admin (nestable + drag-and-drop)
 *
 * @author Yurii Martynchuk <yura@martynchuk.com>
 */
class TreeAdminAsset extends AssetBundle
{
    public $sourcePath = '@martynchuk/yii2tree/assets';

    public $css = [
        'css/nestable.css',
        'css/tree-admin.css',
    ];

    public $js = [
        'js/jquery.nestable.js',
        'js/tree-admin.js',
    ];

    public $depends = [
        YiiAsset::class,
    ];
}
