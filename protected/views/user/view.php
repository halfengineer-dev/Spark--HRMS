<?php
   use app\base\BasePageHeader;
   use app\models\User;
   use app\modules\workflow\widgets\UserAction;
   use yii\helpers\Html;
   use yii\helpers\Url;
   
   /* @var $this yii\web\View */
   /* @var $model app\models\User */
   
   /* $this->title = $model->label() .' : ' . $model->id; */
   $this->params['breadcrumbs'][] = [
       'label' => Yii::t('app', 'Users'),
       'url' => [
           'index'
       ]
   ];
   $this->params['breadcrumbs'][] = (string) $model;
   ?>
<div class="wrapper">
   <div class="card">
      <?php
         echo BasePageHeader::widget([
             'model' => $model
         ]);
         ?>
   </div>
   <div class="user-view">
      <div class="row">
         <div class="col-md-3 pr0">
            <div class="card profile-panel1">
               <div class="card-body">
                  <?php
                     echo Html::img($model->getImageUrl(), [
                         'class' => 'img-fluid',
                         'alt' => $model,
                         'width' => '100%'
                     ])?>
                  <!--  <p>
                     <?=Html::a('Download image ', $model->imageUrl, ['class' => 'btn btn-warning'])?>
                     </p> -->
                  <?php
                     echo \app\components\TDetailView::widget([
                         'model' => $model,
                     
                         'options' => [
                             'class' => 'table border-0 table-striped'
                         ],
                         'attributes' => [
                             // 'id',
                             // 'full_name',
                             // 'email:email',
                             /*
                              * 'password',
                              * 'date_of_birth:date',
                              * 'gender',
                              * 'about_me',
                              * 'contact_no',
                              * 'address',
                              * 'latitude',
                              * 'longitude',
                              * 'city',
                              * 'country',
                              * 'zipcode',
                              * 'language',
                              * 'profile_file',
                              * 'tos:boolean',
                              */
                             [
                                 'attribute' => 'state_id',
                                 'label' => 'Attendance',
                                 'format' => 'raw',
                                 'value' => $model->getAttendanceBadge()
                             ],
                             [
                                 'attribute' => 'state_id',
                                 'label' => 'Currently',
                                 'format' => 'raw',
                                 'value' => $model->getCurrentlyStatus()
                             ],
                             [
                                 'attribute' => 'role_id',
                                 'format' => 'raw',
                                 'value' => $model->getRelatedDataLink('role_id')
                             ],
                     
                             [
                                 'attribute' => 'state_id',
                                 'format' => 'raw',
                                 'value' => $model->getStateBadge()
                             ],
                             [
                                 'attribute' => 'type_id',
                                 'label' => 'Department',
                                 'format' => 'raw',
                                 'value' => $model->getRelatedDataLink('type_id')
                             ],
                             // 'last_visit_time:datetime',
                             // 'last_action_time:datetime',
                             // 'last_password_change:datetime',
                             // 'login_error_count',
                             /* 'activation_key', */
                             // 'timezone',
                             'created_on:date'
                             // 'updated_on:datetime'
                             /*
                          * [
                          * 'attribute' => 'created_by_id',
                          * 'format' => 'raw',
                          * 'value' => $model->getRelatedDataLink ( 'created_by_id' )
                          * ]
                          */
                         ]
                     ])?>
               </div>
            </div>
         </div>
         <div class="col-md-9">
            <div class="card">
               <div class=" card-body profile-panel">
                  <?php
                     $this->context->startPanel();
                     
                     if (User::isAdmin()) {
                         $this->context->addPanelUrl('Performance ', Url::toRoute([
                             'user/summary',
                             'id' => $model->id
                         ]));
                     }
                     $this->context->addPanelPage('Profile', $model, 'userProfile');
                     if (User::isAdmin()) {
                         $this->context->addPanel('Appraisals', 'employeePackages', 'Package', $model);
                         $this->context->addPanel('Skills', 'skills', 'Skill', $model);
                         $this->context->addPanel('Access Cards', 'accessCards', 'AccessCard', $model);
                         $this->context->addPanel('Goals', 'myReviewGoals', 'Goal', $model);
                         $this->context->addPanel('LoginHistories', 'loginHistories', 'LoginHistory', $model);
                     }
                     $this->context->addPanel('Attendance', 'attendanceRecordsUser', 'Record', $model);
                     $this->context->addPanel('Projects', 'pmsProjects', 'Project', $model);
                     $this->context->addPanel('Tasks', 'tasks', 'Task', $model, null, false);
                     $this->context->addPanel('Project Status', 'pmsProjectStatuses', 'ProjectStatus', $model, null, false);
                     $this->context->addPanel('User Status', 'userStatuses', 'UserStatus', $model);
                     $this->context->addPanel('Project Feedback', 'pmsClientFeedbacks', 'ClientFeedback', $model, null, false);
                     $this->context->addPanel('Leave Requests', 'attendanceLeaveRequests', 'LeaveRequest', $model);
                     $this->context->addPanel('Documents', 'wikiDocuments', 'Document', $model);
                     $this->context->addPanel('Files', 'userFiles', 'File', $model);
                     $this->context->addPanel('Tickets', 'helpdeskTickets', 'Ticket', $model);
                     $this->context->addPanel('Permissions', 'helpdeskPermissions', 'Permission', $model);
                     $this->context->addPanel('User Feedback', 'reviewFeedbacks', 'Feedback', $model);
                     $this->context->addPanel('Skills', 'skills', 'Skill', $model);
                     $this->context->addPanel('Feeds', 'myFeeds', 'Feed', $model);
                     $this->context->addPanelUrl('Payslips', Url::toRoute([
                         'payroll/payslip/my'
                     ]));
                     $this->context->endPanel();
                     ?>
               </div>
            </div>
         </div>
      </div>
   </div>
   <?php
      echo UserAction::widget([
          'model' => $model,
          'attribute' => 'state_id',
          'states' => $model->getStateOptions(),
          'visible' => User::isAdmin()
      ]);
      ?>
   <?php echo  \app\modules\comment\widgets\CommentsWidget::widget(['model'=>$model]); ?>
</div>