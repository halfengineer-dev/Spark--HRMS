<!--body-->
    <tr>
        <td align="left" style="padding:20px 40px">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;"><?php echo "Hello" ?>,</h3>
            <p style="text-align: left;"><?php echo "List of tickets not considered yet." ?>
            </p>
            <table align="center" width="100%" border="1" cellspacing="0" cellpadding="5px" class="table-bordered">
              <tr align="center">
                   <th>Ticket</th>
                   <th>Created On</th>
                   <th>Created By</th>
                   <th>Assigned To</th>
              </tr>
                <?php 
                $tasks = $tickets;
                      foreach($tasks as $task) {
                  ?>
               <tr align="center">
                     <td><?php echo $task->linkify() . '&nbsp' . '[' . $task->getState() . ']';?></td>
                    <td><?php echo $task->created_on;?></td>
                    <td><?php echo $task->createdBy;?></td>
                    <td><?php echo $task->assignTo;?></td>
               </tr>   
                <?php } ?>
         </table>
       </td>
   </tr>
 <!--body end-->

