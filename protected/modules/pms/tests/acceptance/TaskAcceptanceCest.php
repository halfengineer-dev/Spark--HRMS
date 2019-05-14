<?php
namespace pms ;
 
class TaskAcceptanceCest 

{
	public $id;
	protected $data = [ ];
	
	public function _data(){
					$this->data['title'] = \Helper::faker()->text(10);
			/* $this->data['description'] = \Helper::faker()->text; */
			$this->data['project_id'] = 1;
			$this->data['type_id'] = 0;
			$this->data['state_id'] = 0;
			/* $this->data['platform_id'] = 1; */
			/* $this->data['test_request_id'] = 1; */
			/* $this->data['milestone_id'] = 1; */
			/* $this->data['duplicate_id'] = 1; */
			/* $this->data['conclusion'] = \Helper::faker()->text(10); */
			$this->data['priority_id'] = 1;
			/* $this->data['start_date'] = 2019-05-13 23:30:36; */
			/* $this->data['end_date'] = 2019-05-13 23:30:36; */
			$this->data['estimated_time'] = \Helper::faker()->text(10);
			$this->data['actual_time'] = \Helper::faker()->text(10);
			$this->data['assign_to_id'] = 1;
	}
	
	public function _before(AcceptanceTester $I) 
	{
			Helper::login($I);
	}
	public function _after(AcceptanceTester $I) {}

	public function IndexWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/pmstask/index' );
			$I->canSeeResponseCodeIs(200);
			$I->seeElement ( '.grid-view' );
			$this->_data();
	}
	public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/pmstask/add' );
			$I->seeElement ( '#task-form' );
			$I->amGoingTo ( 'add form without credentials' );
			$I->click ( '#task-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->expectTo ( 'see validations errors' );
			$req = $I->grabMultiple ( '.required' );
			$count = count ( $req );
			$I->seeNumberOfElements ( '.has-error', $count );
	}
	public function AddWorksWithData(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/pmstask/add' );
			$I->seeElement ( '#task-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Task[title]',$this->data['title']);
			/*$I->fillField ('Task[description]',$this->data['description'] ); */
			$I->fillField ('Task[project_id]',$this->data['project_id']);
			$I->selectOption ('Task[type_id]',$this->data['type_id']);
			$I->selectOption ('Task[state_id]',$this->data['state_id']);
			/*$I->fillField ('Task[platform_id]',$this->data['platform_id']); */
			/*$I->fillField ('Task[test_request_id]',$this->data['test_request_id']); */
			/*$I->fillField ('Task[milestone_id]',$this->data['milestone_id']); */
			/*$I->fillField ('Task[duplicate_id]',$this->data['duplicate_id']); */
			/*$I->fillField ('Task[conclusion]',$this->data['conclusion']); */
			$I->fillField ('Task[priority_id]',$this->data['priority_id']);
			/*$I->fillField ('Task[start_date]',$this->data['start_date']); */
			/*$I->fillField ('Task[end_date]',$this->data['end_date']); */
			$I->fillField ('Task[estimated_time]',$this->data['estimated_time']);
			$I->fillField ('Task[actual_time]',$this->data['actual_time']);
			$I->fillField ('Task[assign_to_id]',$this->data['assign_to_id']);
			$I->click ( '#task-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#task-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
			$I->seeElement ( '.table-bordered');
			$this->id = $I->grabFromCurrentUrl ( '/[=\/](\d+)/' );
	}
	
	public function ViewWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/pmstask/' . $this->id );
			$I->amGoingTo ( 'View task details' );
			$I->canSeeResponseCodeIs(200);
			$I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
			$I->seeElement ( '.table-bordered');
	}
	public function UpdateWorks(AcceptanceTester $I) 
{
			$I->amOnPage ( '/pmstask/update/'. $this->id  );
			$I->seeElement ( '#task-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Task[title]',$this->data['title']);
			/*$I->fillField ('Task[description]',$this->data['description'] ); */
			$I->fillField ('Task[project_id]',$this->data['project_id']);
			$I->selectOption ('Task[type_id]',$this->data['type_id']);
			$I->selectOption ('Task[state_id]',$this->data['state_id']);
			/*$I->fillField ('Task[platform_id]',$this->data['platform_id']); */
			/*$I->fillField ('Task[test_request_id]',$this->data['test_request_id']); */
			/*$I->fillField ('Task[milestone_id]',$this->data['milestone_id']); */
			/*$I->fillField ('Task[duplicate_id]',$this->data['duplicate_id']); */
			/*$I->fillField ('Task[conclusion]',$this->data['conclusion']); */
			$I->fillField ('Task[priority_id]',$this->data['priority_id']);
			/*$I->fillField ('Task[start_date]',$this->data['start_date']); */
			/*$I->fillField ('Task[end_date]',$this->data['end_date']); */
			$I->fillField ('Task[estimated_time]',$this->data['estimated_time']);
			$I->fillField ('Task[actual_time]',$this->data['actual_time']);
			$I->fillField ('Task[assign_to_id]',$this->data['assign_to_id']);
			$I->click ( '#task-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#task-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
		$I->seeElement ( '.table-bordered');
	}
	public function DeleteWorks(AcceptanceTester $I) 
	{
		$I->sendAjaxPostRequest ( '/pmstask/delete/' . $this->id );
			$I->expectTo ( 'delete task works' );
			$I->amOnPage ( '/pmstask/' . $this->id );
			$I->canSeeResponseCodeIs(404);
	}
	
		
	public function ClearWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/pmstask/clear' . $this->id );
		$I->amGoingTo ( 'check  Clear works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
		
	public function ConclusionWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/pmstask/conclusion' . $this->id );
		$I->amGoingTo ( 'check  Conclusion works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
	
}
