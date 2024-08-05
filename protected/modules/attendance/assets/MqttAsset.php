<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\attendance\assets;

use yii\web\AssetBundle;

/**
 * Asset for social icons font.
 */
class MqttAsset extends AssetBundle
{

    /**
     *
     * @inheritdoc
     */
    public $sourcePath = '@app/modules/attendance/assets/src';

    /**
     *
     * @inheritdoc
     */
    public $css = [];

    /**
     *
     * @inheritdoc
     */
    public $js = [
        'mqtt.js'
    ];

    public $jsOptions = [
        'position' => \yii\web\View::POS_HEAD
    ];
}
