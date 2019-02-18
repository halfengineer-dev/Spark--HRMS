<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
class ResumeAcceptanceCest {
	public $id = null;
	public function _before(AcceptanceTester $I) {
		Helper::login ( $I );
	}
	public function _after(AcceptanceTester $I) {
	}
	public function Index(AcceptanceTester $I) {
		$I->amOnPage ( '/resume/index' );
		
		$I->expectTo ( 'See icon in page head' );
		$I->canSeeResponseCodeIs ( 200 );
		$I->seeElement ( '.grid-view' );
	}
	public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I) {
		$I->amOnPage ( '/resume/add' );
		$I->seeElement ( '#resume-form' );
		$I->amGoingTo ( 'add form without credentials' );
		$req = $I->grabMultiple ( '.required' );
		$I->click ( '#resume-form-submit' );
		$I->canSeeResponseCodeIs ( 200 );
		$I->expectTo ( 'see validations errors' );
		$count = count ( $req ) ;
		$I->seeNumberOfElements ( '.has-error', $count );
	}
	public function AddWorksWithData(AcceptanceTester $I) {
		$I->amOnPage ( '/resume/add' );
		$I->seeElement ( '#resume-form' );
		$I->amGoingTo ( 'add form with right data' );
		
		$this->name = Helper::randomName ();
		$I->fillField ( '#resume-full_name', $this->name );
		$this->email = Helper::randomMail ();
		$I->fillField ( '#resume-email', $this->email );
		$I->fillField ( '#resume-mobile_number', '1234567890' );
		/* $I->fillField ('#resume-alternate_contact','Test string'); */
		/* $I->fillField ('#resume-date_of_birth',date ( 'Y-m-d H:i:s' )); */
		$I->selectOption ( '#resume-gender', '0' );
		/* $I->selectOption ('#resume-qualification_type_id','0'); */
		/* $I->fillField ('#resume-specilization','Test string'); */
		$I->selectOption ( '#resume-position_type_id', '0' );
		/* $I->selectOption ('#resume-type_id','0'); */
		$I->selectOption ( '#resume-state_id', '0' );
		/* $I->fillField ('#resume-date',date ( 'Y-m-d H:i:s' )); */
		/* $I->fillField ('#resume-time',date ( 'H:i:s' )); */
		/* $I->fillField ('#resume-follow_up_date',date ( 'Y-m-d H:i:s' )); */
		// $I->checkOption('#resume-is_night_shift','1');
		/* $I->fillField ('#resume-is_bond','true'); */
		/* $I->fillField ('#resume-total_exp','Test string'); */
		/* $I->fillField ('#resume-rel_exp','Test string'); */
		/* $I->fillField ('#resume-current_ctc','Test string'); */
		/* $I->fillField ('#resume-expected_ctc','Test string'); */
		/* $I->fillField ('#resume-notice','Test string'); */
		/* $I->fillField ('#resume-reason','Test string'); */
		/* $I->fillField ('#resume-current_location','Test string'); */
		/* $I->fillField ('#resume-permanent_location','Test string'); */
		/* $I->fillField ('#resume-team_size','Test string'); */
		// $I->checkOption('#resume-is_stared','1');
		// $I->fillField ('#resume-email_subscription','true');
		/* $I->fillField ('#resume-assign_to_id','1'); */
		// $I->fillField ('#resume-created_by_id','1');
		
		$I->click ( 'resume-form-submit' );
		$I->canSeeResponseCodeIs ( 200 );
		$I->dontseeElement ( '#resume-form' );
		
		$I->see ( $this->name, 'h1' );
		$I->seeElement ( '.table.table-bordered' );
		$this->id = $I->grabFromCurrentUrl ( '/[=\/](\d+)/' );
		echo $this->id;
	}
	public function ViewWorks(AcceptanceTester $I) {
		$I->amOnPage ( '/resume/' . $this->id );
		$I->canSeeResponseCodeIs ( 200 );
		$I->amGoingTo ( 'View resume details' );
		// $I->see ( $this->name, 'h1' );
		$I->seeElement ( '.table.table-bordered' );
	}
	public function UpdateWorks(AcceptanceTester $I) {
		$I->amOnPage ( '/resume/update/' . $this->id );
		$I->seeElement ( '#resume-form' );
		$I->amGoingTo ( 'add form with right data' );
		
		$this->name = Helper::randomName ();
		$I->fillField ( '#resume-full_name', $this->name );
		$this->email = Helper::randomMail ();
		$I->fillField ( '#resume-email', $this->email );
		/* $I->fillField ('#resume-mobile_number','Test string'); */
		/* $I->fillField ('#resume-alternate_contact','Test string'); */
		/* $I->fillField ('#resume-date_of_birth',date ( 'Y-m-d H:i:s' )); */
		$I->selectOption ( '#resume-gender', '0' );
		/* $I->selectOption ('#resume-qualification_type_id','0'); */
		/* $I->fillField ('#resume-specilization','Test string'); */
		$I->selectOption ( '#resume-position_type_id', '0' );
		/* $I->selectOption ('#resume-type_id','0'); */
		$I->selectOption ( '#resume-state_id', '0' );
		/* $I->fillField ('#resume-date',date ( 'Y-m-d H:i:s' )); */
		/* $I->fillField ('#resume-time',date ( 'H:i:s' )); */
		$I->fillField ( '#resume-follow_up_date', date ( 'Y-m-d H:i:s' ) );
		// $I->checkOption('#resume-is_night_shift','1');
		/* $I->fillField ('#resume-is_bond','true'); */
		/* $I->fillField ('#resume-total_exp','Test string'); */
		/* $I->fillField ('#resume-rel_exp','Test string'); */
		/* $I->fillField ('#resume-current_ctc','Test string'); */
		/* $I->fillField ('#resume-expected_ctc','Test string'); */
		/* $I->fillField ('#resume-notice','Test string'); */
		/* $I->fillField ('#resume-reason','Test string'); */
		/* $I->fillField ('#resume-current_location','Test string'); */
		/* $I->fillField ('#resume-permanent_location','Test string'); */
		/* $I->fillField ('#resume-team_size','Test string'); */
		// $I->checkOption('#resume-is_stared','1');
		/* $I->fillField ('#resume-email_subscription','true'); */
		/* $I->fillField ('#resume-assign_to_id','1'); */
		/* $I->fillField ('#resume-created_by_id','1'); */
		$I->click ( '#resume-form-submit' );
		$I->canSeeResponseCodeIs ( 200 );
		$I->dontseeElement ( '#resume-form' );
		$I->see ( $this->name, 'h1' );
		$I->seeElement ( '.table.table-bordered' );
	}
	public function Request(AcceptanceTester $I) {
		$I->amOnPage ( '/resume/request/' . $this->id );
		$I->amGoingTo ( 'request information ' );
		$I->seeElement ( '#request-form' );
		$option = $I->grabAttributeFrom ( '#replyform-emailaccount > option:nth-child(2)', 'value' );
		$I->selectOption ( 'ReplyForm[emailAccount]', $option );
		$I->fillField ( '#replyform-email', $this->email );
		$I->fillField ( '#replyform-subject', 'Please update information' );
		$I->seeElement ( '.border-radius' );
		$I->click ( '#request-form-submit' );
		$I->canSeeResponseCodeIs ( 200 );
		$I->dontseeElement ( '#contact-form' );
	}
	public function ReplyFormCanBeSubmittedEmpty(AcceptanceTester $I) {
		$I->amOnPage ( '/resume/reply/' . $this->id );
		$I->seeElement ( '#reply-form' );
		$I->amGoingTo ( 'Send reply ' );
		$I->click ( '#reply-form-submit' );
		$I->canSeeResponseCodeIs ( 200 );
		$I->expectTo ( 'see validations errors' );
		$req = $I->grabMultiple ( '.required' );
		$count = count ( $req ) - 1;
		$I->seeNumberOfElements ( '.has-error', $count );
	}
	public function Reply(AcceptanceTester $I) {
		$I->amOnPage ( '/resume/reply/' . $this->id );
		$I->amGoingTo ( 'Send reply ' );
		$I->seeElement ( '#reply-form' );
		$option = $I->grabAttributeFrom ( '#replyform-emailaccount > option:nth-child(2)', 'value' );
		$I->selectOption ( 'ReplyForm[emailAccount]', $option );
		$I->fillField ( '#replyform-email', $this->email );
		$I->fillField ( '#replyform-subject', 'Reply' );
		$I->fillField ( '#replyform-body', 'Message' );
		$I->click ( '#reply-form-submit' );
		$I->canSeeResponseCodeIs ( 200 );
		$I->dontseeElement ( '#contact-form' );
	}
	 public function DeleteWorks(AcceptanceTester $I) {
		$I->sendAjaxPostRequest ( '/resume/delete/' . $this->id );
		$I->expectTo ( 'delete resume works' );
		$I->amOnPage ( '/resume/' . $this->id );
	} 
}
