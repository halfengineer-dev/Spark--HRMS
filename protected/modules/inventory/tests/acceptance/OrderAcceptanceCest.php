<?php
namespace inventory ;
 
class OrderAcceptanceCest 

{
	public $id;
	protected $data = [ ];
	
	public function _data(){
					$this->data['detail'] = \Helper::faker()->text(10);
			$this->data['inventory_item_id'] = 1;
			$this->data['vendor_id'] = 1;
			$this->data['quantity'] = \Helper::faker()->text(10);
			/* $this->data['expected_date'] = 2019-07-24 10:56:40; */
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
			$I->amOnPage ( '/inventoryorder/index' );
			$I->canSeeResponseCodeIs(200);
			$I->seeElement ( '.grid-view' );
			$this->_data();
	}
	public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventoryorder/add' );
			$I->seeElement ( '#order-form' );
			$I->amGoingTo ( 'add form without credentials' );
			$I->click ( '#order-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->expectTo ( 'see validations errors' );
			$req = $I->grabMultiple ( '.required' );
			$count = count ( $req );
			$I->seeNumberOfElements ( '.has-error', $count );
	}
	public function AddWorksWithData(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventoryorder/add' );
			$I->seeElement ( '#order-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Order[detail]',$this->data['detail']);
			$I->fillField ('Order[inventory_item_id]',$this->data['inventory_item_id']);
			$I->fillField ('Order[vendor_id]',$this->data['vendor_id']);
			$I->fillField ('Order[quantity]',$this->data['quantity']);
			/*$I->fillField ('Order[expected_date]',$this->data['expected_date']); */
			$I->selectOption ('Order[type_id]',$this->data['type_id']);
			$I->selectOption ('Order[state_id]',$this->data['state_id']);
			$I->click ( '#order-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#order-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
			$I->seeElement ( '.table-bordered');
			$this->id = $I->grabFromCurrentUrl ( '/[=\/](\d+)/' );
	}
	
	public function ViewWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventoryorder/' . $this->id );
			$I->amGoingTo ( 'View order details' );
			$I->canSeeResponseCodeIs(200);
			$I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
			$I->seeElement ( '.table-bordered');
	}
	public function UpdateWorks(AcceptanceTester $I) 
{
			$I->amOnPage ( '/inventoryorder/update/'. $this->id  );
			$I->seeElement ( '#order-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Order[detail]',$this->data['detail']);
			$I->fillField ('Order[inventory_item_id]',$this->data['inventory_item_id']);
			$I->fillField ('Order[vendor_id]',$this->data['vendor_id']);
			$I->fillField ('Order[quantity]',$this->data['quantity']);
			/*$I->fillField ('Order[expected_date]',$this->data['expected_date']); */
			$I->selectOption ('Order[type_id]',$this->data['type_id']);
			$I->selectOption ('Order[state_id]',$this->data['state_id']);
			$I->click ( '#order-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#order-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
		$I->seeElement ( '.table-bordered');
	}
	public function DeleteWorks(AcceptanceTester $I) 
	{
		$I->sendAjaxPostRequest ( '/inventoryorder/delete/' . $this->id );
			$I->expectTo ( 'delete order works' );
			$I->amOnPage ( '/inventoryorder/' . $this->id );
			$I->canSeeResponseCodeIs(404);
	}
	
		
	public function CloneWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/inventoryorder/clone' . $this->id );
		$I->amGoingTo ( 'check  Clone works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
		
	public function ClearWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/inventoryorder/clear' . $this->id );
		$I->amGoingTo ( 'check  Clear works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
	
}
