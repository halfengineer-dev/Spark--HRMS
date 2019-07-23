<?php
namespace app\modules\favorite\widgets;

use app\components\TBaseWidget;
use app\modules\favorite\models\Favorite as FavoriteModel;
use yii\data\ActiveDataProvider;
use yii\helpers\Url;

class Favorite extends TBaseWidget
{

    public $model;

    public function renderHtml()
    { ?>
      
        	<span id="favorite-item">
        	&nbsp;<span
        		class="<?php echo ($this->getIsFavorite()->getCount())?'label label-success':'label label-warning empty '?>">
        	Favorite  <i class="fa fa-star"></i></span></span>
       

<?php
$url = Url::toRoute(['/favorite/item/add']);
$id= $this->model->id;
$model=get_class($this->model);
$model = json_encode($model);
$js = "";
$js .= "
$('#favorite-item').click(function() { 
                $.ajax({
                    url : '$url',
                    type:'POST',
                    data:{
                        model:'$model',
                        id:'$id'
                        },
                    success : function (response) {
                        if( response.status = 200 ) {
                            

                        }
                    }
                });
            });";
                
                
        $this->getView()->registerJs($js);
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
