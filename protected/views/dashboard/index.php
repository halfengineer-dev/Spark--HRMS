<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
use app\base\TBaseDashBox;
use app\modules\attendance\models\LeaveRequest;
use app\modules\helpdesk\models\Ticket;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use yii\helpers\Url;
use yii\jui\Tabs;
use yii\bootstrap4\Accordion;
use app\base\TDashboard;
use app\models\User;
use app\modules\pms\models\ProjectStatus;
use app\modules\qa\models\Request;
use app\modules\todo\widgets\TodoFormListWidget;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>

<div class="wrapper">
	<div class="card">

		<div class="card-body">
			Welcome <strong>
				<?php echo Yii::$app->user->identity->full_name; ?>
							</strong>

		</div>
	</div>
	<div class="card">
		<div class="card-body pb-0">
            
<?php
if (defined('ENABLE_LDAP') && User::isAdmin()) {
    echo $this->render('_admin');
}
?>
<?= $this->render ( '_my' )?>
<?= $this->render ( '_managed')?>


  </div>
	</div>

	

<?= TodoFormListWidget::widget(['page' => 5]); ?>
	<div class="clearfix"></div>
<?php
echo TDashboard::widget([
    'items' => $items
]);
?>
</div>
