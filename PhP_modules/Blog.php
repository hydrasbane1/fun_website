<?php
require($_SERVER['DOCUMENT_ROOT'].'/PhP_modules/BlogModel.php');
class BlogPosts{

  public $post_id;
  public $Author;
  public $title;
  public $text;
  public $time;
  public $image;
  function __construct($post_id, $Author, $title, $text, $time, $image){
    $this->post_id = $post_id;
    $this->Author = $Author;
    $this->title = $title;
    $this->text = $text;
    $this->time = $time;
    $this->image = "/".$image;
  }
  function print(){
    echo("
      <div class='Blog'>
        <img src = '$this->image'/>
        <div class='Blog_info'>
          <h3>$this->title</h3>
          <h4>$this->Author</h4>
          <h4>$this->time</h4>
        </div>
        <div>
          <p>$this->text</p>
        </div>
        <form action='Blog' method='POST'>
          <input type='hidden' name='action' value='delete'/>
          <input type='hidden' name='ID' value='$this->post_id'/>
          <button type='submit'>Delete</button>
        </form>
      </div>
    ");
  }
}


class BlogInput{
  function print(){
    echo("
      <div class = 'BlogInput'>
        <form action='Blog' method='POST' enctype='multipart/formdata'>
          <input type='hidden' name='action' value='newpost' />
          <label for='blog_title'>Title:</label>
          <input type='text' id='blog_title' name='blog_title' required>
          </br>
          <label for='blog_text'>Text:</label>
          </br>
          <textarea id='blog_text' name='blog_text' rows='10' columns='30'></textarea>
          </br>
          <button type='submit'>
          submit
          </button>
        </form>
      </div>
    ");
  }
}

$BM = new BlogModel();

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
  if($_POST['action'] == "newpost"){
    $BM -> create_blog_post($_SESSION['userID'], NULL, $_POST['blog_title'], $_POST['blog_text']);
  }elseif($_POST['action'] == "delete"){
    $BM -> delete_blog_post($_POST['ID']);
  }
}
$Posts = "";
$Posts = $BM->get_blog_posts_by_user($UID);

if($UID == $_SESSION['userID']){
  $BI = new BlogInput();
  $BI->print();
}


$VisPosts = array();
foreach($Posts as $Value){
  $Userlist = $LM->getUserByID($Value[1]);
  $User = $Userlist[0];
  $VisPosts[] = new BlogPosts($Value[0],$User[1],$Value[3],$Value[4], $Value[5],$User[4]);
}
foreach($VisPosts as $Value){
  $Value->print();
}




?>
