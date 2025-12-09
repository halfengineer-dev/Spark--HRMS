<?php

/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */
namespace app\assets;

use yii\web\AssetBundle;

/**
 *
 * @copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * @author : Shiv Charan Panjeta < shiv@toxsl.com >
 */
class AppAsset extends AssetBundle
{

    public $baseUrl = '@web';

    public $sourcePath = 'themes/new-html';

    /**
     *
     * @inheritdoc
     */
    public $css = [
        'css/style-admin.css',
        'css/style-responsive.css',
        'css/all.css',
        'css/glyphicon.css'
    ];

    public $cssOptions = [
        'position' => \yii\web\View::POS_HEAD
    ];

    public $jsOptions = [
        'position' => \yii\web\View::POS_HEAD,
        'async' => 'async'
    ];

    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
        'yii\bootstrap5\BootstrapPluginAsset'
    ];
}
