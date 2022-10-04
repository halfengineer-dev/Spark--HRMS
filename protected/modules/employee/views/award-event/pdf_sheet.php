<?php
use app\modules\attendance\models\LeaveRequest;
?>
<div class="card">
	<div class="card-body">
		<div class="content-section">

			<div>
				<h4 class="text-center" style="text-align: center;">
					<strong><u>Awards List</u></strong>
				</h4>
			</div>
			<div id="page">

				<table align="center" width="100%" border="1" cellspacing="0"
					cellpadding="5px" class="table-bordered">

					<tr bgcolor="#ccc">
						<td colspan="8" width="100%" style="text-align: center;"><b>Event Date : <?php

    echo $model->date;
    ?></b></td>
					</tr>
					<tr align="center">
						<td class="subheading centertxt" width="10%">Id</td>
						<td class="subheading centertxt" width="30%">Name</td>
						<td class="subheading centertxt" width="10%">Title</td>
						<td class="subheading centertxt" width="15%">Amount</td>
						<td class="subheading centertxt" width="20%">Type</td>
						<td class="subheading centertxt" width="15%">Created By</td>
					</tr>
			<?php

foreach ($awards->each() as $award) {

    ?>
			<tr align="center">
						<td class="centertxt"><?php

    echo $award->id;
    ?></td>

						<td class="centertxt"><?php

    echo $award->employee;
    ?></td>
						<td class="centertxt"><?php

    echo $award->title;
    ?></td>

						<td class="centertxt"><?php

    echo $award->amount;
    ?></td>
						<td class="centertxt"><?php

    echo $award->period;
    ?></td>
						<td class="centertxt"><?php

    echo $award->createdBy;
    ?></td>

					</tr>
			<?php
}

?>
		</table>

			</div>

		</div>
	</div>
</div>

