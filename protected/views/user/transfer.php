<?php
   use app\components\helpers\Json2Table;
   use app\components\PageHeader;
   use app\components\TActiveForm;
   use app\models\User;
   use yii\helpers\Html;
   
   // $this->title = 'Change Password';
   $this->params['breadcrumbs'][] = [
       'label' => Yii::t('app', 'Change Password'),
       'url' => [
           'index'
       ]
   ];
   $this->params['breadcrumbs'][] = \yii\helpers\Inflector::camel2words(Yii::$app->controller->action->id);
   ?>
<div class="wrapper">
   <div class="user-create">
      <div class="card">
         <?=  PageHeader::widget(['title' => 'Transfering Work of '.$user->full_name]); ?>
      </div>
   </div>
   <div class="content-section clearfix card">
      <header class="card-header">
         <?php echo strtoupper(Yii::$app->controller->action->id); ?>
      </header>
      <div class="card-body">
         <h4>Pending :</h4>
         <div class="w-50 m-auto">
         <?php
            echo Json2Table::arrayToHtmlTableRecursive($data);
            ?>
          </div>
      </div>
      <div class="card-body">
         <?php
            $form = TActiveForm::begin([
                'options'=>[
                    'class'=>'row'
                ],
                'id' => 'user-form'
            ]);
            ?>
         <div class="col-md-6 offset-md-3">
            <?php echo $form->field($model, 'from_user')->dropDownList(User::getActiveUsers(), ['prompt' => '---SELECT---','disabled'=>'disabled']); ?>                             
           
            <?php echo $form->field($model, 'assign_to_id')->dropDownList(User::getActiveUsers(), ['prompt' => '---SELECT---']); ?>                             
         
         <div class="text-center">
            <?= Html::submitButton(Yii::t('app', 'Save'), ['id'=> 'profile-form-submit','class' => 'btn btn-success']) ?>
         </div>
       </div>
         <?php TActiveForm::end(); ?>
      </div>
   </div>
</div>