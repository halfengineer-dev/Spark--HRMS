<?php
namespace attendance ;
 
class LeaveRequestAcceptanceCest 

{
	public $id;
	protected $data = [ ];
	
	public function _data(){
					$this->data['start_date'] = \Helper::faker()->text;
			/* $this->data['end_date'] = 2019-02-24 01:13:01; */
			$this->data['is_halfday'] = \Helper::faker()->boolean;
			$this->data['is_shortleave'] = \Helper::faker()->text(10);
			$this->data['type_id'] = 0;
			$this->data['description'] = \Helper::faker()->text;
			$this->data['state_id'] = 0;
	}
	
	public function _before(AcceptanceTester $I) 
	{
			Helper::login($I);
	}
	public function _after(AcceptanceTester $I) {}

	public function IndexWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/attendanceleave-request/index' );
			$I->canSeeResponseCodeIs(200);
			$I->seeElement ( '.grid-view' );
			$this->_data();
	}
	public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/attendanceleave-request/add' );
			$I->seeElement ( '#leave-request-form' );
			$I->amGoingTo ( 'add form without credentials' );
			$I->click ( '#leave-request-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->expectTo ( 'see validations errors' );
			$req = $I->grabMultiple ( '.required' );
			$count = count ( $req );
			$I->seeNumberOfElements ( '.has-error', $count );
	}
	public function AddWorksWithData(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/attendanceleave-request/add' );
			$I->seeElement ( '#leave-request-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('LeaveRequest[start_date]',$this->data['start_date'] );
			/*$I->fillField ('LeaveRequest[end_date]',$this->data['end_date']); */
			$I->fillField ('LeaveRequest[is_halfday]',$this->data['is_halfday']);
			$I->fillField ('LeaveRequest[is_shortleave]',$this->data['is_shortleave']);
			$I->selectOption ('LeaveRequest[type_id]',$this->data['type_id']);
			$I->fillField ('LeaveRequest[description]',$this->data['description'] );
			$I->selectOption ('LeaveRequest[state_id]',$this->data['state_id']);
			$I->click ( '#leave-request-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#leave-request-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
			$I->seeElement ( '.table-bordered');
			$this->id = $I->grabFromCurrentUrl ( '/[=\/](\d+)/' );
	}
	
	public function ViewWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/attendanceleave-request/' . $this->id );
			$I->amGoingTo ( 'View leave-request details' );
			$I->canSeeResponseCodeIs(200);
			$I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
			$I->seeElement ( '.table-bordered');
	}
	public function UpdateWorks(AcceptanceTester $I) 
{
			$I->amOnPage ( '/attendanceleave-request/update/'. $this->id  );
			$I->seeElement ( '#leave-request-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('LeaveRequest[start_date]',$this->data['start_date'] );
			/*$I->fillField ('LeaveRequest[end_date]',$this->data['end_date']); */
			$I->fillField ('LeaveRequest[is_halfday]',$this->data['is_halfday']);
			$I->fillField ('LeaveRequest[is_shortleave]',$this->data['is_shortleave']);
			$I->selectOption ('LeaveRequest[type_id]',$this->data['type_id']);
			$I->fillField ('LeaveRequest[description]',$this->data['description'] );
			$I->selectOption ('LeaveRequest[state_id]',$this->data['state_id']);
			$I->click ( '#leave-request-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#leave-request-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
		$I->seeElement ( '.table-bordered');
	}
	public function DeleteWorks(AcceptanceTester $I) 
	{
		$I->sendAjaxPostRequest ( '/attendanceleave-request/delete/' . $this->id );
			$I->expectTo ( 'delete leave-request works' );
			$I->amOnPage ( '/attendanceleave-request/' . $this->id );
			$I->canSeeResponseCodeIs(404);
	}
	
		
	public function ClearWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/attendanceleave-request/clear' . $this->id );
		$I->amGoingTo ( 'check  Clear works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
	
}
