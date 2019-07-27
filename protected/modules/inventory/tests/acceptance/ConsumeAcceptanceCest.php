<?php
namespace inventory ;
 
class ConsumeAcceptanceCest 

{
	public $id;
	protected $data = [ ];
	
	public function _data(){
					$this->data['inventory_item_id'] = 1;
			$this->data['quantity'] = \Helper::faker()->text(10);
			/* $this->data['description'] = \Helper::faker()->text; */
			$this->data['type_id'] = 0;
			$this->data['state_id'] = 0;
	}
	
	public function _before(AcceptanceTester $I) 
	{
			Helper::login($I);
	}
	public function _after(AcceptanceTester $I) {}

	public function IndexWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventoryconsume/index' );
			$I->canSeeResponseCodeIs(200);
			$I->seeElement ( '.grid-view' );
			$this->_data();
	}
	public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventoryconsume/add' );
			$I->seeElement ( '#consume-form' );
			$I->amGoingTo ( 'add form without credentials' );
			$I->click ( '#consume-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->expectTo ( 'see validations errors' );
			$req = $I->grabMultiple ( '.required' );
			$count = count ( $req );
			$I->seeNumberOfElements ( '.has-error', $count );
	}
	public function AddWorksWithData(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventoryconsume/add' );
			$I->seeElement ( '#consume-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Consume[inventory_item_id]',$this->data['inventory_item_id']);
			$I->fillField ('Consume[quantity]',$this->data['quantity']);
			/*$I->fillField ('Consume[description]',$this->data['description'] ); */
			$I->selectOption ('Consume[type_id]',$this->data['type_id']);
			$I->selectOption ('Consume[state_id]',$this->data['state_id']);
			$I->click ( '#consume-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#consume-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
			$I->seeElement ( '.table-bordered');
			$this->id = $I->grabFromCurrentUrl ( '/[=\/](\d+)/' );
	}
	
	public function ViewWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventoryconsume/' . $this->id );
			$I->amGoingTo ( 'View consume details' );
			$I->canSeeResponseCodeIs(200);
			$I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
			$I->seeElement ( '.table-bordered');
	}
	public function UpdateWorks(AcceptanceTester $I) 
{
			$I->amOnPage ( '/inventoryconsume/update/'. $this->id  );
			$I->seeElement ( '#consume-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Consume[inventory_item_id]',$this->data['inventory_item_id']);
			$I->fillField ('Consume[quantity]',$this->data['quantity']);
			/*$I->fillField ('Consume[description]',$this->data['description'] ); */
			$I->selectOption ('Consume[type_id]',$this->data['type_id']);
			$I->selectOption ('Consume[state_id]',$this->data['state_id']);
			$I->click ( '#consume-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#consume-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
		$I->seeElement ( '.table-bordered');
	}
	public function DeleteWorks(AcceptanceTester $I) 
	{
		$I->sendAjaxPostRequest ( '/inventoryconsume/delete/' . $this->id );
			$I->expectTo ( 'delete consume works' );
			$I->amOnPage ( '/inventoryconsume/' . $this->id );
			$I->canSeeResponseCodeIs(404);
	}
	
		
	public function CloneWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/inventoryconsume/clone' . $this->id );
		$I->amGoingTo ( 'check  Clone works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
		
	public function ClearWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/inventoryconsume/clear' . $this->id );
		$I->amGoingTo ( 'check  Clear works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
	
}
