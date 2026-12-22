<?PHP

$BM = new BlogModel();

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
  if($_POST['action'] == "newpost"){
    $BM -> create_blog_post($_SESSION['userID'], NULL, $_POST['blog_title'], $_POST['blog_text']);
  }elseif($_POST['action'] == "delete"){
    $BM -> delete_blog_post($_POST['ID']);
  }
}
?>
