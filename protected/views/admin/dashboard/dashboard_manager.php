<?php
/**
 *
 * @copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * @author : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\models\Feed;
use app\models\Message;
use app\models\Project;
use app\models\ProjectInvitation;
use app\models\Task;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use yii\widgets\Pjax;
use app\models\ProjectTeam;
use app\modules\blog\models\Post;
use app\modules\blog\models\Category;

/* @var $this yii\web\View */
// $this->title = Yii::t ( 'app', 'Dashboard' );
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')

];

?>
<?php if (Yii::$app->session->hasFlash('success')): ?>
<div class="alert alert-success">
    <?php echo Yii::$app->session->getFlash('success')?>
</div>
<?php endif; ?>
<?php if (Yii::$app->session->hasFlash('error')): ?>
<div class="alert alert-danger">
    <?php echo Yii::$app->session->getFlash('error')?>
</div>
<?php endif; ?>

<div class="wrapper">

	<!-- new html starts -->

	<div class="row state-overview state-alt">
		<a href="<?php echo Url::toRoute(['/blog/post/index']);?>">
			<div class="col-lg-3 col-sm-6">
				<section class="panel b-border">
					<div class="symbol ">
						<span class="bg-info"><i class="fa fa-eye"></i></span>
					</div>
					<div class="value ">
						<h1 class=""><?= Post::findActive()->count ();?></h1>
						<p>Total Blog</p>
					</div>
				</section>
			</div>
		</a>
	</div>
	<div class="panel">
		<div class="panel-body">
			Welcome <strong>
         <?php
        echo Yii::$app->user->identity->full_name;
        ?></strong>
		</div>
	</div>


	<div class="clearfix"></div>
</div>
