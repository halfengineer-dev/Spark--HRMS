<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
class FeedbackAcceptanceCest 

{
	public $id = null;	
	public $url = null;
	public function _before(AcceptanceTester $I) 
	{
			Helper::login($I);
	}
	public function _after(AcceptanceTester $I) 
	{
	
	
	}

	public function IndexWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/feedback/index' );
			$I->canSeeResponseCodeIs(200);
			$I->seeElement ( '.grid-view' );
	}
	/* public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/feedback/add' );
			$I->seeElement ( '#feedback-form' );
			$I->amGoingTo ( 'add form without credentials' );
			$I->click ( '#feedback-form-submit' );
			$I->expectTo ( 'see validations errors' );
			$req = $I->grabMultiple ( '.required' );
			$count = count ( $req );
			$I->seeNumberOfElements ( '.has-error', $count );
	} */
	/*  public function AddWorksWithData(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/feedback/add' );
			$I->seeElement ( '#feedback-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('#feedback-id','Test string');
			$I->fillField ('#feedback-is_recommended','true');
			$I->fillField ('#feedback-rating','Test string');
			$I->fillField ('#feedback-comment','Test string');
			$I->selectOption ('#feedback-type_id','0'); 
			$I->selectOption ('#feedback-state_id','0');
			$I->fillField ('#feedback-resume_id','1'); 
			$I->fillField ('#feedback-created_by_id','1');
			$I->click ( '#feedback-form-submit' );
			$I->dontseeElement ( '#feedback-form' );
			$I->see ( 'Test String', 'h1' );
			$I->seeElement ( '.table-bordered');
			$this->id = $I->grabFromCurrentUrl ( '/feedback\/(\d+)$/' );
			echo $this->id;
	}  */
	
	
	
	/*  public function GrabUrlForUpdate(AcceptanceTester $I) {
		$I->amOnPage ( '/feedback/index' );
		$I->seeElement ( '.glyphicon.glyphicon-pencil' );
		$this->url = $I->grabAttributeFrom ( 'td a[title=Update]', 'href' );
		echo $this->url;
	}
	public function UpdateWorks(AcceptanceTester $I) 
{
	        $I->amOnPage ( $this->url );
	        $I->amGoingTo ( 'Edit feedback details' );
			$I->seeElement ( '#feedback-form' );
			$I->amGoingTo ( 'add form with right data' );
			$I->checkOption('#feedback-is_recommended','1');
			$I->fillField ('#feedback-rating','Test string');
			$I->fillField ('#feedback-comment','Test string');
		
			$I->selectOption ('#feedback-state_id','0');
			
			$I->click ( '#feedback-form-submit' );
			$I->dontseeElement ( '#feedback-form' );
			$I->see ( 'Test String', 'h1' );
		    $I->seeElement ( '.table-bordered');
	}
	public function DeleteWorks(AcceptanceTester $I) 
	{
		$I->sendAjaxPostRequest ( '/feedback/index/' );
		$I->seeElement ( '.glyphicon-trash' );
		$this->url = $I->grabAttributeFrom ( 'td a[title=Delete]', 'href' );
		$I->sendAjaxPostRequest (  $this->url );
	}  */
	
		

	
	
}
