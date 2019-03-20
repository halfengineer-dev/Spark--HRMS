<?php
use app\components\TGridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
use app\models\User;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\training\models\search\Skill $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php Pjax::begin(['id'=>'skill-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    
echo TGridView::widget([
        'id' => 'skill-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            
            'id',
            [
                'attribute' => 'skill_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->skill;
                }
            ],
           /*  [
                'attribute' => 'session_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('session_id');
                }
            ], */
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
          
            /* 'created_on:datetime',*/
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            
           /*  [
                'class' => 'app\components\TActionColumn',
                'header'=>'<a>Actions</a>'], */
            
            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => '{update}&nbsp;{delete}',
                
                
                
                'visible' => User::isAdmin()
            ],
        ],
    ]); ?>
<?php Pjax::end(); ?>

