<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use yii\helpers\Url;
use app\models\User;
use app\components\notice\Notices;
use app\modules\inventory\models\Item;
 $this->params['breadcrumbs'][] = [
 'label' => Yii::t('app', 'Dashboard')
 ];
 ?>

<?=Notices::widget(); ?>

<div class="wrapper">
	<!--state overview start-->

	<div class="row state-overview">
		<?php if(User::isAdmin()){?>
		<a href="<?php echo Url::toRoute(['/inventory']);?>">
			<div class="col-md-3">
				<div class="widget-overview red ">
					<div class="value-view">
                   <h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php echo Item::find()->where(['state_id' => Item::STATE_LOW])->count ();?></h3>
                	</div>
                <div class="content-view">
                    <p>Low Inventory</p>
                </div>
				
				</div>
			</div>

		</a>	<?php }?>
		</div>
		
		
		<div class="panel">
		<div class="panel-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>


		</div>
	</div>
	
	<div class="panel">
		<div class="panel-body">
	<?php
    $searchModel = new \app\modules\inventory\models\search\Item();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    ?>
	<?php echo $this->render('/item/_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
</div>
