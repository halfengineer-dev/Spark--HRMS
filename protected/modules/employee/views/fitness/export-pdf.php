<?php $user =  $model->employee->user;?>
<table width="100%">
	<thead>
		<tr>
			<th style="text-decoration: underline;">Medical Fitness Certificate</th>
		</tr>
		<tr>
			<th>To be examined by a Registered Medical Practitioner holding a
				Medical Degree <br> (MD/MBBS only)
			</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>
				<table>
					<tr>
						<td style="padding-top: 20px; width: 220px;">Name (In Block
							Letters)</td>
						<td style="border-bottom: 1px dotted #000;"><?= $user->full_name?></td>

					</tr>
					<tr>
						<td style="padding-top: 20px">Father's Name</td>
						<td style="border-bottom: 1px dotted #000;"></td>
					</tr>
					<tr>
						<td style="padding-top: 20px">Blood group/ Anemic(Blood Count)</td>
						<td style="border-bottom: 1px dotted #000;"><?= $model->getBlood()?></td>
					</tr>
					<tr>
						<td style="padding-top: 20px">Heart and Lungs:</td>
						<td style="border-bottom: 1px dotted #000;"></td>
					</tr>
					<tr>
						<td style="padding-top: 20px">Vision (without Glasses) :</td>
						<td>
							<table width="100%">
								<tr>
									<td style="border-bottom: 1px dotted #000;">L:   <?= $model->eyesight_left?></td>
									<td style="border-bottom: 1px dotted #000;">R:   <?= $model->eyesight_right?></td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td style="padding-top: 20px">Color Vision:</td>
						<td style="border-bottom: 1px dotted #000;"></td>
					</tr>
					<tr>
						<td style="padding-top: 20px">Hearing</td>
						<td style="border-bottom: 1px dotted #000;"></td>
					</tr>
					<tr>
						<td style="padding-top: 20px">Hernia/Hydrocele/Piles</td>
						<td style="border-bottom: 1px dotted #000;"></td>
					</tr>
					<tr>
						<td style="padding-top: 20px">Any other Diease diagnosed in past</td>
						<td style="border-bottom: 1px dotted #000;"></td>
					</tr>
					<tr>
						<td style="padding-top: 20px">Allergies, if any:</td>
						<td style="border-bottom: 1px dotted #000;"><?= $model->allergic_to?></td>
					</tr>
					<tr>
						<td colspan="2" style="padding-top: 20px">List of prescribed
							medication, if any....</td>
					</tr>
					<tr>
						<td colspan="2"
							style="padding-top: 20px; border-bottom: 1px dotted #000">1.</td>
					</tr>
					<tr>
						<td colspan="2"
							style="padding-top: 20px; border-bottom: 1px dotted #000">2.</td>
					</tr>
					<tr>
						<td colspan="2"
							style="padding-top: 20px; border-bottom: 1px dotted #000">3.</td>
					</tr>
					<tr>
						<td style="padding-top: 20px;">Any Other remarks</td>
						<td style="border-bottom: 1px dotted #000"></td>
					</tr>
					<tr>
						<td style="padding-top: 50px; line-height: 2" colspan="2">I
							certify that I have carefully examined Mr./Ms.
							.....................................................son
							/daughter of Mr./Ms.
							.........................................................................
							who has signed in my presence. He/she has no mental and physical
							diease and is FIT to work in IT industry.</td>
					</tr>

				</table>
			</td>
	
	</tbody>
</table>
</body>
</html>
