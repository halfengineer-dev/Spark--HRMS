

<?php
   use app\modules\asset\models\Log;
   use app\modules\pms\models\Task;
   
   ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="UTF-8">
      <title>Visitor Detail</title>
      <link type="text/css" media="print" rel="stylesheet" href="css.css">
      <style type="text/css">
         .pull-right {
         text-align: right;
         }
         img {
         max-width: 100px;
         }
         .main-outer {
         background-color: #fbfbfb;
         background-position: center center;
         background-size: 300px auto;
         padding: 50px;
         }
         .bold {
         font-weight: 900;
         }
         .tg-amwm {
         font-weight: bold;
         text-align: center;
         vertical-align: top
         }
         .tg-yw4l {
         vertical-align: top;
         text-align: center;
         font-size: 20px;
         }
         .
      </style>
   </head>
   <body>
      <h3 class="tg-amwm">User Exit Checklist</h3>
      <span> Date : <?= date('Y-m-d') ?></span>
      <?php
         foreach ($models as $model) {
         
             ?>
      <table width="100%">
         <tr>
            <td>
               <table width="100%" border="1" style="border-collapse: collapse"
                  cellpadding="10">
                  <tr>
                     <td style="font-size: 14px;" width="50%">Name :  <?php echo $model->employee->full_name;?></td>
                     <td style="font-size: 14px;" width="50%">Designation :  <?php echo $model->employee->designation;?></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="50%">Emp. Code :  <?php echo $model->employee->emp_code;?></td>
                     <td style="font-size: 14px;" width="50%">Department :  <?php echo $model->employee->user->department;?></td>
                  </tr>
               </table>
            </td>
         </tr>
         <tr>
            <td><br><br></td>
         </tr>
         <tr>
            <td>
               <table width="100%" border="1" style="border-collapse: collapse"
                  cellpadding="12">
                  <tr>
                     <td style="font-size: 14px;" width="30%">Last Working Day</td>
                     <td style="font-size: 14px;" width="50%"><?php echo $model->last_working_date;?></td>
                     <td width="20%"></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="30%">Notice Period</td>
                     <td style="font-size: 14px;" width="50%"><?php echo $model->employee->notice_period_days;?></td>
                     <td width="20%"></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="30%">Employee D.O.J</td>
                     <td style="font-size: 14px;" width="50%"><?php echo $model->employee->joining_date;?></td>
                     <td width="20%"></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="30%">Employee Date Of Leaving</td>
                     <td style="font-size: 14px;" width="50%"><?php echo $model->last_working_date;?></td>
                     <td width="20%"></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="30%">Health Insurance Card</td>
                     <td style="font-size: 14px;" width="50%"><?php echo isset($model->employee->healthCards->card) ? $model->employee->healthCards->card : 'NA';?></td>
                     <td width="20%"></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="30%">
                        Offfice Assets
                        <ul>
                           <li>&nbsp;Access/Identity Card</li>
                           <li>&nbsp;Laptop</li>
                           <li>&nbsp;Office Keys</li>
                           <li>&nbsp;Data Cable</li>
                        </ul>
                     </td>
                     <td style="font-size: 14px;" width="50%">
                        <?php
                           $assets = Log::find()->where([
                               'user_id' => $model->employee_id
                           ])->andWhere([
                               'state_id' => Log::STATE_ACTIVE
                           ]);
                           if ($assets->count() > 0) {
                               foreach ($assets->each() as $asset) {
                                   echo $asset->device;
                               }
                           }
                           ?>
                     </td>
                     <td width="20%"></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="30%">Tasks</td>
                     <td style="font-size: 14px;" width="50%">
                        <?php
                           $query = Task::find()->where([
                               'assign_to_id' => $model->employee_id
                           ])
                               ->andWhere([
                               'not in',
                               'state_id',
                               [
                                   Task::STATE_CLOSED,
                                   Task::STATE_FIXED,
                                   Task::STATE_UNDERREVIEW
                               ]
                           ])
                               ->count();
                           echo $query;
                           ?>
                     </td>
                     <td style="font-size: 14px;" width="20%"></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="30%">Handed over all the details to Team Lead</td>
                     <td style="font-size: 14px;" width="50%"><?= $model->employee->user->department->manager; ?></td>
                     <td style="font-size: 14px;" width="20%"></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="30%">NDA Signed</td>
                     <td style="font-size: 14px;" width="50%"></td>
                     <td style="font-size: 14px;" width="20%"></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="30%">IT Clearance</td>
                     <td style="font-size: 14px;" width="50%"><?= $dept_it->manager ?></td>
                     <td style="font-size: 14px;" width="20%"></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="30%">HR Clearance</td>
                     <td style="font-size: 14px;" width="50%"><?= $dept_hr->manager; ?></td>
                     <td style="font-size: 14px;" width="20%"></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="30%">Manager Clearance</td>
                     <td style="font-size: 14px;" width="50%"></td>
                     <td style="font-size: 14px;" width="20%"></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="30%">Management</td>
                     <td style="font-size: 14px;" width="50%"></td>
                     <td style="font-size: 14px;" width="20%"></td>
                  </tr>
               </table>
            </td>
         </tr>
      </table>
      <br>
      <br>
      <?php
         }
         ?>
      <br>
   </body>
</html>

