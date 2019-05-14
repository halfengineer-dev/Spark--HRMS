<?php
namespace qa ;
 
class RequestAcceptanceCest 

{
	public $id;
	protected $data = [ ];
	
	public function _data(){
					$this->data['title'] = \Helper::faker()->text(10);
			/* $this->data['description'] = \Helper::faker()->text; */
			$this->data['build_path'] = \Helper::faker()->text(10);
			$this->data['build_access'] = \Helper::faker()->text;
			$this->data['platform_id'] = 1;
			$this->data['test_plan_id'] = 1;
			$this->data['project_id'] = 1;
			$this->data['type_id'] = 0;
			$this->data['state_id'] = 0;
			$this->data['priority_id'] = 1;
			$this->data['progress_id'] = 1;
			/* $this->data['check_date'] = 2019-05-13 23:31:28; */
			/* $this->data['start_date'] = 2019-05-13 23:31:28; */
			/* $this->data['end_date'] = 2019-05-13 23:31:28; */
			$this->data['result'] = \Helper::faker()->text;
			$this->data['assign_to_id'] = 1;
	}
	
	public function _before(AcceptanceTester $I) 
	{
			Helper::login($I);
	}
	public function _after(AcceptanceTester $I) {}

	public function IndexWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/qarequest/index' );
			$I->canSeeResponseCodeIs(200);
			$I->seeElement ( '.grid-view' );
			$this->_data();
	}
	public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/qarequest/add' );
			$I->seeElement ( '#request-form' );
			$I->amGoingTo ( 'add form without credentials' );
			$I->click ( '#request-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->expectTo ( 'see validations errors' );
			$req = $I->grabMultiple ( '.required' );
			$count = count ( $req );
			$I->seeNumberOfElements ( '.has-error', $count );
	}
	public function AddWorksWithData(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/qarequest/add' );
			$I->seeElement ( '#request-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Request[title]',$this->data['title']);
			/*$I->fillField ('Request[description]',$this->data['description'] ); */
			$I->fillField ('Request[build_path]',$this->data['build_path']);
			$I->fillField ('Request[build_access]',$this->data['build_access'] );
			$I->fillField ('Request[platform_id]',$this->data['platform_id']);
			$I->fillField ('Request[test_plan_id]',$this->data['test_plan_id']);
			$I->fillField ('Request[project_id]',$this->data['project_id']);
			$I->selectOption ('Request[type_id]',$this->data['type_id']);
			$I->selectOption ('Request[state_id]',$this->data['state_id']);
			$I->fillField ('Request[priority_id]',$this->data['priority_id']);
			$I->fillField ('Request[progress_id]',$this->data['progress_id']);
			/*$I->fillField ('Request[check_date]',$this->data['check_date']); */
			/*$I->fillField ('Request[start_date]',$this->data['start_date']); */
			/*$I->fillField ('Request[end_date]',$this->data['end_date']); */
			$I->fillField ('Request[result]',$this->data['result'] );
			$I->fillField ('Request[assign_to_id]',$this->data['assign_to_id']);
			$I->click ( '#request-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#request-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
			$I->seeElement ( '.table-bordered');
			$this->id = $I->grabFromCurrentUrl ( '/[=\/](\d+)/' );
	}
	
	public function ViewWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/qarequest/' . $this->id );
			$I->amGoingTo ( 'View request details' );
			$I->canSeeResponseCodeIs(200);
			$I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
			$I->seeElement ( '.table-bordered');
	}
	public function UpdateWorks(AcceptanceTester $I) 
{
			$I->amOnPage ( '/qarequest/update/'. $this->id  );
			$I->seeElement ( '#request-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Request[title]',$this->data['title']);
			/*$I->fillField ('Request[description]',$this->data['description'] ); */
			$I->fillField ('Request[build_path]',$this->data['build_path']);
			$I->fillField ('Request[build_access]',$this->data['build_access'] );
			$I->fillField ('Request[platform_id]',$this->data['platform_id']);
			$I->fillField ('Request[test_plan_id]',$this->data['test_plan_id']);
			$I->fillField ('Request[project_id]',$this->data['project_id']);
			$I->selectOption ('Request[type_id]',$this->data['type_id']);
			$I->selectOption ('Request[state_id]',$this->data['state_id']);
			$I->fillField ('Request[priority_id]',$this->data['priority_id']);
			$I->fillField ('Request[progress_id]',$this->data['progress_id']);
			/*$I->fillField ('Request[check_date]',$this->data['check_date']); */
			/*$I->fillField ('Request[start_date]',$this->data['start_date']); */
			/*$I->fillField ('Request[end_date]',$this->data['end_date']); */
			$I->fillField ('Request[result]',$this->data['result'] );
			$I->fillField ('Request[assign_to_id]',$this->data['assign_to_id']);
			$I->click ( '#request-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#request-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
		$I->seeElement ( '.table-bordered');
	}
	public function DeleteWorks(AcceptanceTester $I) 
	{
		$I->sendAjaxPostRequest ( '/qarequest/delete/' . $this->id );
			$I->expectTo ( 'delete request works' );
			$I->amOnPage ( '/qarequest/' . $this->id );
			$I->canSeeResponseCodeIs(404);
	}
	
		
	public function ClearWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/qarequest/clear' . $this->id );
		$I->amGoingTo ( 'check  Clear works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
	
}
