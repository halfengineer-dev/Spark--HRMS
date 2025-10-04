<?php
?>
<div class="card">
	<div class="card-body">
		<div class="content-section">

			<div>
				<h4 class="text-center" style="text-align: center;">
					<strong><u>Electricity Reading Sheet</u></strong>
				</h4>
			</div>
			<div id="page">

				<table align="center" width="100%" border="1" cellspacing="0"
					cellpadding="5px" class="table-bordered">
					<tr bgcolor="#ccc">
						<td colspan="7" width="100%" style="text-align: center;"><b>Date : <?php

    echo date('d F Y', strtotime($date)) . " ( " . date('l', strtotime($date)) . " )";
    ?></b></td>
					</tr>
					<tr align="center">
						<td class="subheading centertxt" width="10%">SR. No</td>
						<td class="subheading centertxt" width="30%">Date</td>
						<td class="subheading centertxt" width="25%">Time</td>
						<td class="subheading centertxt" width="15%">Meter</td>
						<td class="subheading centertxt" width="15%">Reading</td>
						<td class="subheading centertxt" width="15%">Total Charges</td>
						<td class="subheading centertxt" width="15%">Created on</td>
					</tr>
			<?php if (!empty($readings)): ?>
                                        <?php foreach ($readings as $reading): ?>
                                            <tr>
						<td style="padding: 0.5rem"><?= $reading->id ?></td>
						<td style="padding: 0.5rem"><?= $reading->date ?></td>
						<td style="padding: 0.5rem"><?= $reading->time ?></td>
						<td style="padding: 0.5rem"><?= $reading->meter->meter_number ?></td>
						<td style="padding: 0.5rem"><?= $reading->value ?></td>
						<td style="padding: 0.5rem"><?= $reading->value * $reading->getUnitRate() ?></td>
						<td style="padding: 0.5rem"><?= $reading->created_on ?></td>
					</tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
						<td colspan="7" class="text-center text-muted">No readings found
							for this date</td>
					</tr>
                                    <?php endif; ?>
		</table>

			</div>

		</div>
	</div>
</div>

