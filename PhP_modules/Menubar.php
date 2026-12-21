<!DOCTYPE html>
<?php
class menuItem{
	public $label;
	public $link;

	function __construct($label,$link){
		$this->label = $label;
		$this->link = $link;
	}
	function print(){
		return("<li><a href=$this->link>$this->label</a></li>");
	}
}

class menuBar{

	public $menuItems = array();
	public $ID;

	function __construct($menuItems, $ID){
		$this->menuItems = $menuItems;
		$this->ID = $ID;
	}

	function print(){
		$hold = '<div id="' . $this->ID . '">
								<ul>';
		foreach ($this->menuItems as $i) {
			$hold = $hold . $i->print();
		}
		$hold = $hold . "	</ul>
							</div>";

		return $hold;
	}
}





?>
