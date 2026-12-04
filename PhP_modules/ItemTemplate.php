<?php
Class Item{

	Public $title;
	Public $body;

	Function set_details($title, $body){
		$this->title = $title;
		$this->$body = $body;
	}
	Function print(){
		echo(
			"<div>
				<H3>$this->title</H3>
				</p>$this->body</p>
			</div>"
		);
	}
}
?>
