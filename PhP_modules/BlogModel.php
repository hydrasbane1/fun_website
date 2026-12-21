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
//$pdo = require_once('DB.php');

class BlogModel{
  public function create_blog_post($author_id, $post_reply, $title, $content){
    global $pdo;
    $sql = "INSERT INTO blog_posts (author_id, post_reply, title, content) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$author_id, $post_reply, $title, $content]);
  }
  public function delete_blog_post($id){
    global $pdo;
    $sql = "DELETE FROM blog_posts WHERE post_id=?";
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
    $stmt->execute([$author_id]);
    $output = $stmt->fetchAll();
    return($output);
  }
}

?>
