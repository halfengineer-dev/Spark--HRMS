<?php
namespace inventory ;
 
class ItemAcceptanceCest 

{
	public $id;
	protected $data = [ ];
	
	public function _data(){
					$this->data['title'] = \Helper::faker()->text(10);
			$this->data['min_threshold'] = \Helper::faker()->text(10);
			$this->data['max_threshold'] = \Helper::faker()->text(10);
			$this->data['type_id'] = 0;
			$this->data['state_id'] = 0;
			/* $this->data['current_stock'] = \Helper::faker()->text(10); */
			/* $this->data['company_id'] = 1; */
	}
	
	public function _before(AcceptanceTester $I) 
	{
			Helper::login($I);
	}
	public function _after(AcceptanceTester $I) {}

	public function IndexWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventoryitem/index' );
			$I->canSeeResponseCodeIs(200);
			$I->seeElement ( '.grid-view' );
			$this->_data();
	}
	public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventoryitem/add' );
			$I->seeElement ( '#item-form' );
			$I->amGoingTo ( 'add form without credentials' );
			$I->click ( '#item-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->expectTo ( 'see validations errors' );
			$req = $I->grabMultiple ( '.required' );
			$count = count ( $req );
			$I->seeNumberOfElements ( '.has-error', $count );
	}
	public function AddWorksWithData(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventoryitem/add' );
			$I->seeElement ( '#item-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Item[title]',$this->data['title']);
			$I->fillField ('Item[min_threshold]',$this->data['min_threshold']);
			$I->fillField ('Item[max_threshold]',$this->data['max_threshold']);
			$I->selectOption ('Item[type_id]',$this->data['type_id']);
			$I->selectOption ('Item[state_id]',$this->data['state_id']);
			/*$I->fillField ('Item[current_stock]',$this->data['current_stock']); */
			/*$I->fillField ('Item[company_id]',$this->data['company_id']); */
			$I->click ( '#item-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#item-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
			$I->seeElement ( '.table-bordered');
			$this->id = $I->grabFromCurrentUrl ( '/[=\/](\d+)/' );
	}
	
	public function ViewWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventoryitem/' . $this->id );
			$I->amGoingTo ( 'View item details' );
			$I->canSeeResponseCodeIs(200);
			$I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
			$I->seeElement ( '.table-bordered');
	}
	public function UpdateWorks(AcceptanceTester $I) 
{
			$I->amOnPage ( '/inventoryitem/update/'. $this->id  );
			$I->seeElement ( '#item-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Item[title]',$this->data['title']);
			$I->fillField ('Item[min_threshold]',$this->data['min_threshold']);
			$I->fillField ('Item[max_threshold]',$this->data['max_threshold']);
			$I->selectOption ('Item[type_id]',$this->data['type_id']);
			$I->selectOption ('Item[state_id]',$this->data['state_id']);
			/*$I->fillField ('Item[current_stock]',$this->data['current_stock']); */
			/*$I->fillField ('Item[company_id]',$this->data['company_id']); */
			$I->click ( '#item-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#item-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
		$I->seeElement ( '.table-bordered');
	}
	public function DeleteWorks(AcceptanceTester $I) 
	{
		$I->sendAjaxPostRequest ( '/inventoryitem/delete/' . $this->id );
			$I->expectTo ( 'delete item works' );
			$I->amOnPage ( '/inventoryitem/' . $this->id );
			$I->canSeeResponseCodeIs(404);
	}
	
		
	public function CloneWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/inventoryitem/clone' . $this->id );
		$I->amGoingTo ( 'check  Clone works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
		
	public function ClearWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/inventoryitem/clear' . $this->id );
		$I->amGoingTo ( 'check  Clear works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
	
}
