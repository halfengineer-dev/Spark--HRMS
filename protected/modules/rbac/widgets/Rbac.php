<?php
namespace app\modules\workflow\widgets;

use app\components\TBaseWidget;
use app\modules\workflow\models\Approval;
use Yii;
use yii\data\ActiveDataProvider;
use yii\bootstrap4\Html;
use yii\helpers\Url;

class Rbac extends TBaseWidget
{

    public function init()
    {
        parent::init();
    }

    public function renderHtml()
    {
        if ($this->visible == false) {
            return;
        }

        $count = $this->getPendings()->getCount();
        if ($count == 0) {
            return;
        }

        ?>
	<div class='alert alert-warning'>
		<button class="btn bg-white btn-icon">
			<i class="zmdi zmdi-check"></i>
		</button>
    <?php

        echo Html::a($this->getPendings()->getCount() . ' Pending Approvals ', Url::toRoute('/workflow/approval/pending'), [
            'class' => 'btn btn-white'
        ]);
        echo Html::a( 'Add RBAC', Url::toRoute('/rbac/rule/add'), [
            'class' => 'btn btn-white pull-right'
        ]);
        ?>
      </div>
<?php
    }

    protected function getPendings()
    {
        $query = Approval::find()->where([
            'user_id' => Yii::$app->user->id,
            // 'type_id' => Rule::TYPE_STATE_CHANGE,
            'state_id' => Approval::STATE_REJECTED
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