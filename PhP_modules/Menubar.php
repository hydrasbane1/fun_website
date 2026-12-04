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


$MainArray = array(
		new menuItem("vtm fan page","VampireFanPage"),
		new menuItem("3D Testing","3DTesting"),
		new menuItem("about me!","aboutMe"),
		new menuItem("Create Account","regPage")
);
$sideArray = array(
		new menuItem("thing1","VampireFanPage"),
		new menuItem("thing2","3DTesting"),
		new menuItem("thing3","aboutMe"),
		new menuItem("thing4","regPage")
);

$mainBar = new menuBar($MainArray,"menuBar");
$sideBar = new menuBar($sideArray,"sideBar");


?>
