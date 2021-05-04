

<?php
   use app\modules\asset\models\Log;
   use app\modules\pms\models\Task;
use app\modules\hris\models\WfhRequest;
   ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="UTF-8">
      <title>Assets</title>
      <link type="text/css" media="print" rel="stylesheet" href="css.css">
   </head>
   <body>
      <table width="100%">
         <tr>
            <td align="center">
               <img
                  src="<?php echo $this->theme->getUrl('img/toxsl_logo.png')?>">
               <h3 style="font-size: 24px; margin: 10px; text-align: center;">ToXSL
                  Technologies Private Limited
               </h3>
               <p style="font-size: 14px; margin: 0; text-align: center;">C-127,
                  2nd Floor, Phase 8 Industrial Area, Mohali, Punjab 160071
               </p>
            </td>
         </tr>
         <tr>
            <td style="text-align: center; padding-top: 10px;">
               <br>
               <h5 style="font-weight: 400; text-align: center; font-size: 20px;">WFH Assets Request
               </h5>
               <br>
            </td>
         </tr>
         <tr>
            <td>
               <table width="100%" border="1" style="border-collapse: collapse">
                  <tr>
                     <td style="font-size: 14px;padding:10px" width="50%">Name :  <?php echo $model->assignTo->profile->full_name;?></td>
                     <td style="font-size: 14px;padding:10px" width="50%">Designation :  <?php echo $model->assignTo->profile->designation;?></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;padding:10px" width="50%">Emp. Code :  <?php echo $model->assignTo->profile->emp_code;?></td>
                     <td style="font-size: 14px;padding:10px" width="50%">Date :  <?php echo date('Y-m-d') ?></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;padding:10px" width="50%">Contact :  <?php echo ($model->assignTo->profile) ? $model->assignTo->profile->contact_no : '';?></td>
                     <td style="font-size: 14px;padding:10px" width="50%">Alternate Contact :  <?php echo $model->alternate_contact;?></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;padding:10px" width="100%" colspan="2">Address :  <?php echo $model->address;?></td>
                  </tr>
                  <tr>
                     <td style="font-size: 14px;" width="100%" colspan="2">
                        <table width="100%" style="border-collapse: collapse">
                           <tbody>
                             <?php if($model->type_id == WfhRequest::TYPE_REQUIRED){?>
                              <tr>
                                 <td style="font-size: 14px;border-right:1px solid #000;padding:10px;border-bottom:1px solid #000;" width="30%">Office Assets
                                 </td>
                                 <td style="font-size: 14px;border-right:1px solid #000;padding:10px;border-bottom:1px solid #000;" width="50%">
                                    <?php echo $model->description;?>
                                 </td>
                                 <td width="20%" style="padding:10px;border-bottom:1px solid #000"></td>
                              </tr>
                              <?php } ?>
                              <tr>
                                 <td style="font-size: 14px;border-right:1px solid #000;padding:10px" width="30%">IT Clearance</td>
                                 <td style="font-size: 14px;border-right:1px solid #000;padding:10px" width="50%"><?= $dept_it->manager;?></td>
                                 <td style="font-size: 14px;padding:10px;" width="20%"></td>
                              </tr>
                              <tr>
                                 <td style="font-size: 14px;border-right:1px solid #000;border-top:1px solid #000;padding:10px" width="30%">HR Clearance</td>
                                 <td style="font-size: 14px;border-right:1px solid #000;border-top:1px solid #000;padding:10px" width="50%"><?= $dept_hr->manager;?></td>
                                 <td style="font-size: 14px;padding:10px;border-top:1px solid #000" width="20%"></td>
                              </tr>
                              <tr>
                                 <td style="font-size: 14px;border-right:1px solid #000;border-top:1px solid #000;padding:10px;" width="30%">Manager Clearance</td>
                                 <td style="font-size: 14px;border-right:1px solid #000;border-top:1px solid #000;padding:10px;" width="50%"></td>
                                 <td style="font-size: 14px;padding:10px;border-top:1px solid #000;" width="20%"></td>
                              </tr>
                               <tr>
                                 <td style="font-size: 14px;border-right:1px solid #000;border-top:1px solid #000;padding:10px;width:50%">Approved On</td>
                                 <td colspan="2" style="font-size: 14px;border-top:1px solid #000;padding:10px;width:50%">Completed On</td>
                              </tr>
                           </tbody>
                        </table>
                     </td>
                  </tr>
               </table>
            </td>
         </tr>
         <tr>
         <td>
         <table border="0" cellpadding="6" cellspacing="0" style="width:100%">
	<tbody>
	<tr>
	 <td> 
	 <br>
	 <br>
	 I have been issued these assets for work from home. 
	 <br>
	 <br>
	  <br>
	 </td>
	 </tr>
		<tr>
			<td colspan="2">Date:
			</td>
			</tr>
			<tr>
			<td>
				Place :
			</td>
			<td style="text-align:right;">Employee&rsquo;s Signature</td>
		</tr>
	</tbody>
</table>
         </td>
         </tr>
         
         <tr>
            <td>
               <table width="100%">
                  <tr>
                     <td>
                        <h3><strong>TERMS AND CONDITIONS</strong></h3>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <table width="100%">
                           <tr>
                              <td>
                                 <h4 style="margin-bottom: 10px;">1. PERFORMANCE EXPECTATION</h4>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <ul>
                                    <li>Unless repugnant to the context or if to the contrary is provided in this Remote Agreement, all company policies, timing requirements, duties and obligations of the Employee shall continue to remain in full force and effect, and shall be adhered to by the Employee under all circumstances. This Remote Agreement is in addition to and a supplement original employee agreement 1 entered with the Employee on his / her joining.</li>
                                    <li>The Employee agrees that while working remotely he / she shall remain available at all times during the remote work schedule, discuss issues with the manager when required, be available for video conferencing when required, stay available to physically attend scheduled work meetings when requested by the manager and take breaks in accordance with the applicable company policies.</li>
                                    <li>The Parties agree that that this Remote Agreement shall be closely evaluated during the first month to ensure that the Employee's work quality, efficiency, and productivity are not compromised by the work from home arrangement under this Remote Agreement.</li>
                                    <li>The Employee agrees that if the manager 2 deems that the remote work arrangement described in this Remote Agreement is not working effectively or as intended, the Employer may amend the Remote Agreement to ensure better efficiency and productivity.</li>
                                    <li>Employer may at any time in its sole discretion terminate this Remote Agreement and require the Employee to attend and work from the regular office premises.</li>
                                 </ul>
                              </td>
                           </tr>
                        </table>
                        <br>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <table width="100%">
                           <tr>
                              <td>
                                 <h4> 2. INTERNET</h4>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <ul>
                                    <li>The Employee agrees to procure and ensure a robust working internet / broadband connection with sufficient bandwidth and data allowance at the Employees remote work site at the Employee's own cost and expense to enable him / her to carry out his / her duties efficiently and effectively.</li>
                                    <li>The Employer shall not be responsible for any internet connectivity issues whatsoever at the Employee's remote work site, and the Employee shall assume all accountability and responsibility for the same 3 .</li>
                                 </ul>
                              </td>
                           </tr>
                        </table>
                        <br>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <table>
                           <tr>
                              <td>
                                 <h4> 3. DATA SECURITY</h4>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <ul>
                                    <li>The Employee shall not compromise the confidentiality or security of Employer information due to remote computer access. This includes maintaining data security and confidentiality to the same degree as maintained by the Employer, and as required under the employment contract of the Employee.</li>
                                    <li>The Employee is responsible for keeping all documents and information associated with the Employer under lock and key at all times (except when in use) and use a unique password for the laptop and any other digital devices to restrict unauthorized access to such devices.</li>
                                    <li>The laptop, information, equipment and documents etc. provided by the Employer must be used only for work-related purposes. The laptop shall not be used for personal work or social media browsing and must not be used by any other person who is not an employee for any purpose whatsoever.</li>
                                    <li>The Employee agrees that he / she will make all reasonable efforts to minimize access to the remote work site by family, friends and visitors to ensure data safety.</li>
                                    <li>Any breaches of confidentiality and non-disclosure obligations and / or information security, whether by accident or design, during the remote work arrangement under this Remote Agreement may result in the termination of the Remote Agreement, termination of the main employment agreement as well as further disciplinary actions including summary termination of employment and recovery of damages.</li>
                                 </ul>
                              </td>
                           </tr>
                        </table>
                        <br>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <table width="100%">
                           <tr>
                              <td>
                                 <h4>4. EXCLUSIVE OWNERSHIP</h4>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <ul>
                                    <li>The Parties agree that any material prepared, or intellectual property generated by the Employee in the course of paid employment during this Remote Agreement is and will be the property of the Employer and must be returned to the Employer upon cessation of this Remote Agreement. The Employee shall have no claims whatsoever over such material or intellectual property.</li>
                                 </ul>
                              </td>
                           </tr>
                        </table>
                        <br>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <table width="100%">
                           <tr>
                              <td>
                                 <h4>5. EXPENSES</h4>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <ul>
                                    <li>The Employee agrees to bear all living, travel, repair and logistic expenses that arise from and during the term of this Remote Agreement.</li>
                                 </ul>
                              </td>
                           </tr>
                        </table>
                        <br>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <table width="100%">
                           <tr>
                              <td>
                                 <h4>6. LIABILITY</h4>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <ul>
                                    <li>The Employee agrees to accept any and all liability whatsoever for all costs, expenses, damages, injury or losses that may result from this Remote Agreement, including loss or damage to the Employer-provided equipment.</li>
                                    <li>The Employee agrees that if any such liability is assessed by the Employer, the Employer may deduct the due damages from the salary of the Employee. If the due damages exceed the salary, the Employer has the right to recover the same from the Employee.</li>
                                 </ul>
                              </td>
                           </tr>
                        </table>
                        <br>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <table width="100%">
                           <tr>
                              <td>
                                 <h4>7. MONITORING</h4>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <ul>
                                    <li>You have access to ProMIS.ONE. You are required to submit project status and daily status regularly. Also you are required to be online on Messenger provided.</li>
                                    <li>You must be in touch with project managers. Failure to respond would be considered violation.</li>
                                    <li>Tampering/Cheating in anyway would be violation of this agreement and may results in disciplinary actions.</li>
                                    <li>The Employee agrees that the Employer has and hereby allows the Employer the right to enter, search, and monitor the computer files or email of any employee, without any advance notice, for business purposes such as investigating theft, disclosure of confidential business or proprietary information, or personal abuse of the system, or monitoring work flow or productivity.</li>
                                 </ul>
                              </td>
                           </tr>
                        </table>
                        <br>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <table width="100%">
                           <tr>
                              <td>
                                 <h4>8. TERMINATION</h4>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <ul>
                                    <li>The Employer may terminate this Remote Agreement with immediate effect without any cause at any time at its sole discretion and require the Employee to attend and work from the regular office premises.</li>
                                 </ul>
                              </td>
                           </tr>
                        </table>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <table width="100%">
                           <tr>
                              <td>
                                 <p><strong>Self Declaration:</strong></p>
                              </td>
                           </tr>
                            <tr>
                              <td>
                                 <ul>
                              <li>I agree to adhere to the Company's policies and procedures is unaffected by the fact that I will be working from home.</li>
                              <li>I agree to allow access, by prior arrangement, to my manager, IT staff, portable appliance testing staff and any other Council employee who requires access to perform their duties;</li>
                              <li>I understand that I may be required to attend a company office from time to time during my home working hours (e.g. to attend a team meeting);</li>
                              <li>I understand the provision for the home working agreement to be cancelled by myself</li>
                              <li>or the Council.</li>
                              <li>Please sign to confirm that you have read, understood and agree to the conditions</li>
                              <li>relating to the home working arrangement:</li>
                           </ul>
                              </td>
                           </tr>
                            <tr>
                              <td>
                                 <p>Please sign to confirm that you have read, understood and agree to the conditions relating to the home working arrangement:</p>
                              </td>
                           </tr>

                        </table>
                        </td>
                  </tr>
               </table>
            </td>
         </tr>
         <tr>
            <td style="color: #000; font-size: 16px;" align="right">Signature</td>
         </tr>
      </table>
   </body>
</html>

