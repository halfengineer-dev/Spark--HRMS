<?php
namespace pms ;
 
class ProjectAcceptanceCest 

{
	public $id;
	protected $data = [ ];
	
	public function _data(){
					$this->data['title'] = \Helper::faker()->text(10);
			/* $this->data['description'] = \Helper::faker()->text; */
			$this->data['client_id'] = 1;
			/* $this->data['is_public'] = \Helper::faker()->text(10); */
			/* $this->data['is_archived'] = \Helper::faker()->boolean; */
			/* $this->data['planned_start_date'] = 2019-05-13 23:30:15; */
			/* $this->data['planned_end_date'] = 2019-05-13 23:30:15; */
			/* $this->data['conclusion'] = \Helper::faker()->text; */
			/* $this->data['type_id'] = 0; */
			$this->data['state_id'] = 0;
			$this->data['company_id'] = 1;
			/* $this->data['progress_id'] = 1; */
			/* $this->data['avg_rate'] = \Helper::faker()->text(10); */
			/* $this->data['total_time'] = \Helper::faker()->text(10); */
			/* $this->data['lead_id'] = 1; */
			/* $this->data['old_project_id'] = 1; */
			$this->data['manager_id'] = 1;
	}
	
	public function _before(AcceptanceTester $I) 
	{
			Helper::login($I);
	}
	public function _after(AcceptanceTester $I) {}

	public function IndexWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/pmsproject/index' );
			$I->canSeeResponseCodeIs(200);
			$I->seeElement ( '.grid-view' );
			$this->_data();
	}
	public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/pmsproject/add' );
			$I->seeElement ( '#project-form' );
			$I->amGoingTo ( 'add form without credentials' );
			$I->click ( '#project-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->expectTo ( 'see validations errors' );
			$req = $I->grabMultiple ( '.required' );
			$count = count ( $req );
			$I->seeNumberOfElements ( '.has-error', $count );
	}
	public function AddWorksWithData(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/pmsproject/add' );
			$I->seeElement ( '#project-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Project[title]',$this->data['title']);
			/*$I->fillField ('Project[description]',$this->data['description'] ); */
			$I->fillField ('Project[client_id]',$this->data['client_id']);
			/*$I->fillField ('Project[is_public]',$this->data['is_public']); */
			/*$I->fillField ('Project[is_archived]',$this->data['is_archived']); */
			/*$I->fillField ('Project[planned_start_date]',$this->data['planned_start_date']); */
			/*$I->fillField ('Project[planned_end_date]',$this->data['planned_end_date']); */
			/*$I->fillField ('Project[conclusion]',$this->data['conclusion'] ); */
			/*$I->selectOption ('Project[type_id]',$this->data['type_id']); */
			$I->selectOption ('Project[state_id]',$this->data['state_id']);
			$I->fillField ('Project[company_id]',$this->data['company_id']);
			/*$I->fillField ('Project[progress_id]',$this->data['progress_id']); */
			/*$I->fillField ('Project[avg_rate]',$this->data['avg_rate']); */
			/*$I->fillField ('Project[total_time]',$this->data['total_time']); */
			/*$I->fillField ('Project[lead_id]',$this->data['lead_id']); */
			/*$I->fillField ('Project[old_project_id]',$this->data['old_project_id']); */
			$I->fillField ('Project[manager_id]',$this->data['manager_id']);
			$I->click ( '#project-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#project-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
			$I->seeElement ( '.table-bordered');
			$this->id = $I->grabFromCurrentUrl ( '/[=\/](\d+)/' );
	}
	
	public function ViewWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/pmsproject/' . $this->id );
			$I->amGoingTo ( 'View project details' );
			$I->canSeeResponseCodeIs(200);
			$I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
			$I->seeElement ( '.table-bordered');
	}
	public function UpdateWorks(AcceptanceTester $I) 
{
			$I->amOnPage ( '/pmsproject/update/'. $this->id  );
			$I->seeElement ( '#project-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Project[title]',$this->data['title']);
			/*$I->fillField ('Project[description]',$this->data['description'] ); */
			$I->fillField ('Project[client_id]',$this->data['client_id']);
			/*$I->fillField ('Project[is_public]',$this->data['is_public']); */
			/*$I->fillField ('Project[is_archived]',$this->data['is_archived']); */
			/*$I->fillField ('Project[planned_start_date]',$this->data['planned_start_date']); */
			/*$I->fillField ('Project[planned_end_date]',$this->data['planned_end_date']); */
			/*$I->fillField ('Project[conclusion]',$this->data['conclusion'] ); */
			/*$I->selectOption ('Project[type_id]',$this->data['type_id']); */
			$I->selectOption ('Project[state_id]',$this->data['state_id']);
			$I->fillField ('Project[company_id]',$this->data['company_id']);
			/*$I->fillField ('Project[progress_id]',$this->data['progress_id']); */
			/*$I->fillField ('Project[avg_rate]',$this->data['avg_rate']); */
			/*$I->fillField ('Project[total_time]',$this->data['total_time']); */
			/*$I->fillField ('Project[lead_id]',$this->data['lead_id']); */
			/*$I->fillField ('Project[old_project_id]',$this->data['old_project_id']); */
			$I->fillField ('Project[manager_id]',$this->data['manager_id']);
			$I->click ( '#project-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#project-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
		$I->seeElement ( '.table-bordered');
	}
	public function DeleteWorks(AcceptanceTester $I) 
	{
		$I->sendAjaxPostRequest ( '/pmsproject/delete/' . $this->id );
			$I->expectTo ( 'delete project works' );
			$I->amOnPage ( '/pmsproject/' . $this->id );
			$I->canSeeResponseCodeIs(404);
	}
	
		
	public function CloseAllWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/pmsproject/close-all' . $this->id );
		$I->amGoingTo ( 'check  CloseAll works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
		
	public function ArchivedWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/pmsproject/archived' . $this->id );
		$I->amGoingTo ( 'check  Archived works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
		
	public function CalendarWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/pmsproject/calendar' . $this->id );
		$I->amGoingTo ( 'check  Calendar works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
		
	public function TasksWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/pmsproject/tasks' . $this->id );
		$I->amGoingTo ( 'check  Tasks works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
		
	public function AssignWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/pmsproject/assign' . $this->id );
		$I->amGoingTo ( 'check  Assign works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
		
	public function TeamWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/pmsproject/team' . $this->id );
		$I->amGoingTo ( 'check  Team works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
		
	public function ClearWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/pmsproject/clear' . $this->id );
		$I->amGoingTo ( 'check  Clear works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
		
	public function SearchWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/pmsproject/search' . $this->id );
		$I->amGoingTo ( 'check  Search works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
	
}
