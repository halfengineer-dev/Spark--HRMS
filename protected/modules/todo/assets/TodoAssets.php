<?php
namespace app\modules\todo\assets;

use yii\web\AssetBundle;

class TodoAssets extends AssetBundle
{

    /**
     *
     * @inheritdoc
     */
    public $sourcePath = '@app/modules/todo/assets';

    /**
     *
     * @inheritdoc
     */
    public $css = [
        'todo-style.css'
    ];
}
