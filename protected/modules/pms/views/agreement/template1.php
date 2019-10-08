

<?php
use app\modules\pms\models\Milestone;
?>
<font face="arial">
	<h4>
		<center align="center">SOFTWARE DEVELOPMENT AGREEMENT</center>
	</h4>
	<p>
		<b>THIS AGREEMENT </b>is made on <b><?php echo date('M d,Y');?> BETWEEN</b>
	</p>
	<p>
		1. <b>[" <?php
if (! empty($client->company_name)) {
    echo $client->company_name;
}
?>",<?php echo $client->address;?>], </b>(the " Client "); and
	</p>
	<p>
		2. <b>["<?php echo "ToXSL Technologies Pvt. Ltd, C-127,Sector -72, Mohali, India"; ?>"] </b>
		<b>, </b>(the " Developer "),
	</p>
	<p>
		WHEREAS, Developer is engaged in the business of Web and
		Android/iPhone Application development, WHEREAS, Client wishes to
		utilize the services of Developer in connection with the development
		of certain software identified as <b><?php echo $project->title;?></b>(the
		"Software").
	</p>
	<p>NOW, THEREFORE, Developer and Client agree as follows:</p>
	<ol type="1">
      <?php if($checks['is_scope']){?>
      <li><b> Scope of Services</b> <br /> Developer will perform the
			services described in requirement document, in order to develop and
			implement the Software according to specifications and completion
			time set forth therein. Client will cooperate with Developer's
			reasonable requests for information and data necessary for the
			completion of the Work.</li>
      <?php }?>
      <?php if($checks['is_terms']){?>
      <li><b> Term and Termination</b> <br /> Unless terminated as
			provided herein, this Agreement shall commence on the Effective Date
			and will extend to and terminate upon completion of Developer's work.
			Client may terminate this agreement without cause upon thirty (30)
			days written notice. Either party may terminate this Agreement for
			material breach, provided, however, that the terminating party has
			given the other party at least twenty-one (21) days written notice of
			and the opportunity to cure the breach.</li>
      <?php }?>
      <?php if($checks['is_confidential']){?>
      <li><b> Ownership of Intellectual Property</b> <br> To the extent
			that Developer has received payment of compensation as provided in
			this Agreement, Developer hereby assigns to Client all rights, title,
			and interest in any intellectual property created of developed by
			Developer for Client under this Agreement.</li>
      <?php }?>
      <?php if($checks['is_warranty']){?>
      <li><b> Confidential Information</b> <br /> All information
			relating to Client that is known to be confidential or proprietary,
			or which is clearly marked as such, will be held in confidence by
			Developer and will not be disclosed or used by Developer except to
			the extent that such disclosure or use is reasonably necessary to the
			performance of Developer's Work. All information relating to
			Developer that is known to be confidential or proprietary, or which
			is clearly marked as such, will be held in confidence by Client and
			will not be disclosed or used by Client except to the extent that
			such disclosure or use is reasonably necessary to the performance of
			Client's duties and obligations under this Agreement. The obligations
			of confidentiality will extend for a period of <b>20 </b>Months after
			the termination of this Agreement, but will not apply with respect to
			information that is independently developed by the parties, lawfully
			becomes a part of the public domain, or of which the parties gained
			knowledge or possession free of any confidentiality obligation.</li>
      <?php }?>
      <?php if($checks['is_liability']){?>
      <li><b>Warranty and Disclaimer</b> <br> Developer warrants the
			Developer's Work will be performed in a workmanlike manner and in
			conformity with generally prevailing industry standards. THIS
			WARRANTY IS EXCLUSIVE AND IS IN LIEU OF ALL OTHER WARRANTIES, WHETHER
			EXPRESS OR IMPLIED, INCLUDING ANY WARRANTIES OF MERCHANTABILITY OR
			FITNESS FOR A PARTICULAR PURPOSE AND ANY ORAL OR WRITTEN
			REPRESENTATIONS, PROPOSALS OR STATEMENTS MADE ON OR PRIOR TO THE
			EFFECTIVE DATE OF THIS AGREEMENT.</li>
		<br>
		<br>
      <?php }?>
      <?php if($checks['is_parties']){?>
      <li><b>Limitation of Liability</b> <br /> NEITHER PARTY TO THIS
			AGREEMENT SHALL BE LIABLE TO ANY OTHER PARTY FOR ANY SPECIAL,
			INDIRECT, INCIDENTAL OR CONSEQUENTIAL DAMAGES (INCLUDING DAMAGES FOR
			LOSS OF BUSINESS, PROFITS. DATA OR ANY OTHER LOSS) INCURRED OR
			SUFFERED BY THE OTHER ARISING AS A RESULT OF OR RELATED TO THE
			PERFORMANCE OF DEVELOPER'S WORK, WHETHER IN CONTRACT, TORT OR
			OTHERWISE, EVEN IT HAS BEEN ADVISED OF THE POSSIBILITY OF SUCH LOSS
			OR DAMAGES.</li>
		<li><b>Relation of Parties</b><br /> The performance by Developer of
			its duties and obligations under this Agreement will be that of an
			independent contractor, and nothing in this agreement will create or
			imply an agency relationship between Developer and Client.</li>
      <?php }?>
      <?php if($checks['is_mediation']){?>
      <li><b>Arbitration and Mediation</b><br /> Except as described in
			Paragraph 2, if any dispute arises under the terms of this Agreement,
			the parties agree to select a mutually agreeable neutral third party
			to help them mediate it. If the mediation is unsuccessful, the
			parties agree that the dispute shall be decided by binding
			arbitration under the rules issued by the American Arbitration
			Association. The decision of the arbitrator shall be final. Costs and
			fees (other than attorneys fees) associated with the mediation or
			arbitration shall be shared equally by the parties. Each party shall
			be responsible for its attorneys' fees associated with arbitration.</li>
      <?php }?>
      <?php if($checks['is_miscellaneous']){?>
      <li><b> Miscellaneous</b> <br /> This Agreement shall be construed
			pursuant to the laws of the Courts in Mohali. This Agreement may not
			be modified or amended except by written notice, which is signed by
			authorized representatives of each of the parties. A party's failure
			to exercise, or delay in exercising any rights hereunder will not be
			deemed to be a waiver of such right. If any provision of this
			Agreement is held invalid or otherwise unenforceable, the
			enforceability of the remaining provisions of this Agreement will not
			be impaired thereby.</li>
      <?php }?>
      <?php if($checks['is_payment']){?>
      <li><b>Price and Payment Terms </b> <br /> Client will pay
			Developer for the Work <b>'<?php echo Milestone::totalAmount($project->id);?>'</b>
			for the services rendered by Developer during the term of this
			agreement. Developer shall invoice Client monthly for services
			performed during the preceding month. Client shall deliver funds to
			Developer within <b>
         <?php echo $start = $project->planned_start_date;?> </b> and <b><?php echo $end = $project->planned_end_date;?>
         </b> days of receipt of an invoice from Developer. In the event
			of termination without cause, Client agrees to pay Developer for all
			of Developer's Work performed up to the date of termination.</li>
      <?php }?>
   </ol> <br>
	<h4> <?php //if($data['milestones']){?> Milestone Terms:</h4>
   <?php if($milestones){?>
   <div class="table-responsive">
		<table border="1" align="center" font-family="arial" class="table"
			width="100%">
			<tbody>
				<tr bgcolor="#ccc">
					<td class="subheading tbltd centertxt">S.No</td>
					<td class="subheading tbltd centertxt">Deliverable</td>
					<td class="subheading tbltd centertxt">Description</td>
					<td class="subheading tbltd centertxt">End Date</td>
					<td class="subheading tbltd centertxt">Amount</td>
				</tr>
            <?php
    foreach ($milestones as $key => $milestone) {
        ?>
            <tr align="center">
					<td class="centertxt"><?php
        echo ++ $key;
        ?>
               </td>
					<td class="centertxt"><?php
        echo $milestone->title;
        ?>
               </td>
					<td class="centertxt"><?php
        echo $milestone->description;
        ?>
               </td>
					<td class="centertxt"><?php
        echo $milestone->planned_end_date;
        ?>
               </td>
					<td class="centertxt"><?php
        echo $milestone->currency->symbol . $milestone->amount;
        ?>
               </td>
				</tr>
            <?php }?>
            <tr>
					<td bgcolor="#ccc" class="subheading tbltd centertxt" colspan="4">Total</td>
					<td class="centertxt"><?php  echo Milestone::totalAmount($project->id);?>
               </td>
				</tr>
			</tbody>
		</table>
      <?php }?> 
   </div> <br /> <br /> 
   <?php if($checks['is_deliverable']){ ?>
   <table border="1" align="center" font-family="arial" class="table"
		width="100%">
		<tr bgcolor="#ccc">
			<td class="subheading tbltd centertxt" colspan="2">
				<center>
					<b>Deliverables</b>
				</center>
			</td>
		</tr>
		<tr bgcolor="#ccc">
			<td class="subheading tbltd centertxt">S.No</td>
			<td class="subheading tbltd centertxt">Deliverable</td>
		</tr>
      <?php foreach ($platforms as $key=> $platform) {?>
      <tr align="center">
			<td class="centertxt"><?php echo ++$key;?></td>
			<td class="centertxt"><?php echo $platform->type->title.' Application';?></td>
		</tr>
      <?php }?>
   </table>
   <?php }?>
   <br /> <br />
   <?php if($checks['is_task']){ ?>
   <table border="1" align="center" font-family="arial" class="table"
		width="100%">
		<tr bgcolor="#ccc">
			<td class="subheading tbltd centertxt" colspan="2">
				<center>
					<b>Project Tasks</b>
				</center>
			</td>
		</tr>
		<tr bgcolor="#ccc">
			<td class="subheading tbltd centertxt">S.No</td>
			<td class="subheading tbltd centertxt">Tasks</td>
		</tr>
      <?php foreach ($tasks as $key=> $task) {?>
      <tr align="center">
			<td class="centertxt"><?php echo ++$key;?></td>
			<td class="centertxt"><?php echo $task->title;?></td>
		</tr>
      <?php }?>
   </table>
   <?php }/* } */?> <br>IN WITNESS WHEREOF, the parties have executed
	this Agreement effective the date first stated above. <br> <br>
	<table border="0" align="left" class="table" width="100%">
		<tr>
			<td class="lefttxt" align="left">By:</td>
			<td class="lefttxt"><?php
if (! empty($client->company_name)) {
    echo $client->company_name;
}
?>
         </td>
			<td class="righttxt" align="left">By:</td>
			<td class="righttxt" align="left">ToXSL Technologies Pvt. Ltd</td>
		</tr>
		<tr>
			<td class="lefttxt" align="left">Name:</td>
			<td class="lefttxt" align="left"><?php
if (! empty($client->name)) {
    echo $client->name;
}
?>
         </td>
			<td class="righttxt" align="left">Name:</td>
			<td class="righttxt" align="left">Shiv Charan Panjeta</td>
		</tr>
		<tr>
			<td class="lefttxt" align="left">Title:</td>
			<td class="lefttxt" align="left"></td>
			<td class="righttxt" align="left">Title:</td>
			<td class="righttxt" align="left">CEO</td>
		</tr>
		<tr>
			<td class="lefttxt" align="left">Address:</td>
			<td class="lefttxt" align="left"><?php echo $client->address;?>
         </td>
			<td class="righttxt" align="left">Address:</td>
			<td class="righttxt" align="left"><?php echo "ToXSL Technologies Pvt. Ltd"; ?>
         </td>
		</tr>
	</table>
</font>

