<?php
/*
CREATE TABLE blog_posts(
  post_id serial PRIMARY KEY,
  author_id integer,
  post_reply integer,
  title varchar(30),
  content text,
  created_at timestamp(0) with time zone DEFAULT CURRENT_TIMESTAMP
);
*/
$pdo = require 'DB.php';

class BlogModel{
  public function create_blog_post($author_id, $post_reply, $title, $content){
    global $pdo;
    $sql = "INSERT INTO blog_posts (author_id, post_reply, title, cotent) VALUES (?, ?, ?, ?)"
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$author_id, $post_reply, $title, $content]);
  }
  public function delete_blog_post($id){
    global $pdo;
    $sql = "DELETE * FROM blog_posts WHERE post_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
  }
  public function get_blog_post_by_id($id){
    global $pdo;
    $sql = "SELECT * FROM blog_posts WHERE post_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $output = $stmt->fetchAll();
    return($output);
  }
  public function get_blog_posts_by_user($author_id){
    global $pdo;
    $sql = "SELECT * FROM blog_posts WHERE author_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->ececute([$author_id]);
    $output - $stmt->fetchAll();
    return($output);
  }
}
class BlogPosts{

  public $post_id;
  public $Author;
  public $title;
  public $text;

  function print(){
    function __construct($post_id, $Author, $title, $text){
      $this->post_id = $post_id;
      $this->Author = $Author;
      $this->title = $title;
      $this->text = $text;
    }
    function __construct($arr){

    }
    echo("
      <div>
      <h3>$title</h3>
      <h4>$Author<h4>
      <p>$text</p>
      </div>
    ");
  }
}


class BlogInput{
  function print(){
    echo("
      <div>
        <form action='' method='POST' enctype='multipart/formdata'>
          <label for='blog_title'>Title:</label>
          <input type='text' id='blog_title' name='blog_title' required>
          <label for='blog_text'>Text:</label>
          <textarea id='blog_text' name='blog_text rows='10' columns='30'>
            BLOG TEXT
          </textarea>
        </form>
      </div>
    ");
  }
}
?>
