<?php
namespace app\modules\favorite\widgets;

use app\components\TBaseWidget;
use app\modules\favorite\models\Favorite as FavoriteModel;
use yii\data\ActiveDataProvider;

class Favorite extends TBaseWidget
{

    public $model;

    public function renderHtml()
    {
        ?>
        <div class="">
        	<a href="<?php echo $this->model->getUrl('favorite');?>"> 
        	<span
        		class="<?php echo ($this->getIsFavorite()->getCount())?'glyphicon glyphicon-star':'glyphicon glyphicon-star-empty'?>">
        	</span></a>
        </div>

<?php
    }

    public function getIsFavorite()
    {
        $query = FavoriteModel::find()->where([
            'model_type' => get_class($this->model),
            'model_id' => $this->model->id,
            'state_id' => FavoriteModel::STATE_ACTIVE,
            'created_by_id' => \Yii::$app->user->id
        ]);

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 5
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
    }
}
