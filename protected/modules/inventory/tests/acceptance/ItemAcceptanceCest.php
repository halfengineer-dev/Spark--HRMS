<?php
namespace inventory ;
 
use AcceptanceTester;
use Helper;

class ItemAcceptanceCest 

{
	public $id;
	protected $data = [ ];
	
	public function _data()
	{
			$this->data['title'] = \Helper::faker()->text(10);
			$this->data['min_threshold'] = \Helper::faker()->text(10);
			$this->data['max_threshold'] = \Helper::faker()->text(10);
			$this->data['type_id'] = 1;
			$this->data['state_id'] = 1;
			/* $this->data['current_stock'] = \Helper::faker()->text(10); */
			/* $this->data['company_id'] = 1; */
	}
	
	public function _before(AcceptanceTester $I) 
	{
			Helper::login($I);
	}
	public function _after(AcceptanceTester $I) {}

	/**
	 *
	 * @group admin
	 */
	public function IndexWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventory/item/index' );
			$I->canSeeResponseCodeIs(200);
			$I->seeElement ( '.grid-view' );
			$this->_data();
	}
	
	/**
	 *
	 * @group admin
	 */
	public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventory/item/add' );
			$I->seeElement ( '#item-form' );
			$I->amGoingTo ( 'add form without credentials' );
			$I->click ( '#item-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->expectTo ( 'see validations errors' );
			$req = $I->grabMultiple ( '.required' );
			$count = count ( $req ) -1;
			$I->seeNumberOfElements ( '.has-error', $count );
	}
	
	/**
	 *
	 * @group admin
	 */
	public function AddInvetoryType(AcceptanceTester $I)
	{
	    $I->amOnPage('/inventory/type/add');
	    $I->seeElement('#type-form');
	    $I->amGoingTo('add form with right data');
	    
	    $I->fillField('Type[title]', $this->data['title']);
	    $I->selectOption('Type[state_id]', $this->data['state_id']);
	    $I->click('#type-form-submit');
	    $I->canSeeResponseCodeIs(200);
	    $I->dontseeElement('#type-form');
	    $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
	    $I->seeElement('.table-bordered');
	}
	
	
	/**
	 *
	 * @group admin
	 */
	public function AddWorksWithData(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventory/item/add' );
			$I->seeElement ( '#item-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Item[title]',$this->data['title']);
			$I->fillField ('Item[min_threshold]',10);
			$I->fillField ('Item[max_threshold]',20);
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
	
	/**
	 *
	 * @group admin
	 */
	public function ViewWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/inventory/item/view/' . $this->id );
			$I->amGoingTo ( 'View item details' );
			$I->canSeeResponseCodeIs(200);
			$I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
			$I->seeElement ( '.table-bordered');
	}
	
	/**
	 *
	 * @group admin
	 */
	public function UpdateWorks(AcceptanceTester $I) 
    {
			$I->amOnPage ( '/inventory/item/update/'. $this->id  );
			$I->seeElement ( '#item-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Item[title]',$this->data['title']);
			$I->fillField ('Item[min_threshold]',15);
			$I->fillField ('Item[max_threshold]',30);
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

	/**
	 *
	 * @group admin
	 */
	public function CloneWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/inventory/item/clone/' . $this->id );
		$I->amGoingTo ( 'check  Clone works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}

	/**
	 *
	 * @group admin
	 */
	public function DeleteWorks(AcceptanceTester $I)
	{
	    $I->sendAjaxPostRequest ( '/inventory/item/delete/' . $this->id );
	    $I->expectTo ( 'delete item works' );
	    $I->amOnPage ( '/inventory/item/view/' . $this->id );
	    $I->canSeeResponseCodeIs(404);
	}
		
	/**
	 *
	 * @group admin
	 */
	public function ClearWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/inventory/item/clear' );
		$I->amGoingTo ( 'check  Clear works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
	
}
