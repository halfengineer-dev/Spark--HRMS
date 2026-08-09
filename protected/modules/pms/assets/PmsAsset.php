<?php
namespace app\modules\pms\assets;

use yii\web\AssetBundle;

class PmsAsset extends AssetBundle
{
    public $sourcePath = '@app/modules/pms/assets/src';

    public $css = [
        'css/style-pms.css'
    ];

    public $js = [
        'js/timer.jquery.min.js'
    ];
}
