<?php
use app\components\TActiveForm;
use yii\helpers\Html;
use yii\widgets\ListView;
use yii\helpers\Url;
use app\components\grid\TGridView;
use app\modules\pms\models\Task;
?>
<link rel="stylesheet"
	href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css"
	integrity="sha512-aOG0c6nPNzGk+5zjwyJaoRUgCdOrfSDhmMID2u4+OIslr0GjpLKo7Xm0Ao3xmpM4T8AmIouRkqwj1nrdVsLKEQ=="
	crossorigin="anonymous" referrerpolicy="no-referrer" />
<script
	src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"
	integrity="sha512-uto9mlQzrs59VwILcLiRYeLKPPbS/bT71da/OEBYEwcdNUk8jYIy+D176RYoop1Da+f9mvkYrmj5MCLZWEtQuA=="
	crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://code.jquery.com/jquery-migrate-3.0.0.min.js"></script>




<div class="wrapper">
	<div class="card">

		<div class="task-create">
	<?=  \app\components\PageHeader::widget(["model"=>$project]); ?>
</div>

	</div>
	<div class="container-fluid">
		<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>
<?php
$title = '';
if (isset($keyword) && ! empty($keyword)) {
    $title = $keyword;
}

?>
		<div class="card">
			<div class="card-body">

				<div class="row">
					<div class="col-md-6 offset-md-3">
                     <?php
                    $form = TActiveForm::begin([
                        'layout' => 'inline',
                        'id' => 'search-form',
                        'action' => Url::current()
                    ]);
                    ?> 	
                      <div class="d-md-flex align-items-start w-100">
							<div class="flex-grow-1 ">
					 <?php echo $form->field($model, 'title')->textInput(['value' => $title,'maxlength' => 256,'class' => 'form-control w-100']) ?>
							 <br> <br> <br>
							</div>
							<div class="text-center ml-sm-3">
						<?= Html::submitButton( Yii::t('app', 'Search'), ['id'=> 'search-form-submit','class' =>  'btn btn-primary']) ?>
					</div>
                     <?php    TActiveForm::end();?> 
                     </div>

					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php if(isset($project) && isset($keyword) && !empty($keyword)){?>
<!-- ---------Particular project data --------->
<section class="cx-blog-section">
	<div class="container-fluid ">
		<div class="card">
	<?php
    if (isset($keyword)) {
        ?> 
			<div class="card-header"> 
            You search : <?= Html::encode($keyword) ?>
            </div>

			<div class="card-body">
				<div class="row">
					<div class="col-12">
						<h3><?= $project?></h3>
             <?php
        echo ListView::widget([
            'dataProvider' => $dataProvider,
            'options' => [
                'tag' => 'div',
                'class' => 'row'
            ],
           /*  'itemOptions' => [
                'class' => 'col-md-6'
            ], */
            'viewParams' => [
                'keyword' => $keyword,
                'project_id' => $project->id
            ],

            'itemView' => '_search'
        ]);
        ?>	
               </div>
				</div>
			</div>
  <?php
    }
    ?>

			<div class="card-body">
				<div class="row">
					<div class="col-12">
						<h3><?= Yii::t('app','Other Projects')?></h3>
    <?php
    echo ListView::widget([
        'dataProvider' => $alldataProvider,
        'options' => [
            'tag' => 'div',
            'class' => 'row'
        ],
        'viewParams' => [
            'keyword' => $keyword
        ],

        'itemView' => '_search'
    ]);
    ?>	
               </div>
				</div>
			</div>
			<div class="col-md-12 m-3">
				<div class="text-center ml-sm-3">
					<a
						href="<?=Url::toRoute(['/pms/task/add','id' => $id,'m' => $m,'ticket_id' => $ticket_id,'type' => $type,'bug' => $bug, 'q'=>$keyword])?>">
						<button type="submit" class='btn btn-primary'>
							<i class="fa fa-plus"></i> Add
						</button>
					</a>
				</div>
			</div>
		</div>
	</div>

</section>
<?php }?>
<script>
  $(document).ready(function () {
       $("#task-title").autocomplete({
               source: function(request, response){
                       $.ajax({
                             url: "<?= Url::toRoute('/pms/task/task-search')?>",  
                             dataType: 'JSON',
                             data: {value: request.term},
                             success: function (result){
                             var keys = result['data'];
                             response($.map( keys, function(i){                             
                             return{
                            	 label : i
                			 };
                      }));
               }
              });
        },
      delay: 100,
     autoFocus: true ,
   });
   });
</script>