<?php
if ((include $_SERVER["DOCUMENT_ROOT"].'/PhP_modules/DB_Config.php') == false){
	$config_file = fopen($_SERVER["DOCUMENT_ROOT"].'/PhP_modules/DB_Config.php',"w");
	$txt = "<?php
						\$servertype = 'pgsql';
						\$host = 'localhost';
						\$port = '3306';
						\$db = 'DATABASENAME';
						\$user = 'USERNAME';
						\$password = 'PASSWORD';
					?>";
	fwrite($config_file, $txt);
	fclose($config_file);
	include $_SERVER["DOCUMENT_ROOT"].'/PhP_modules/DB_Config.php';
}

function check_for_user_table(){
	global $pdo;
	$sql = "SELECT 1 FROM users LIMIT 1";
	$stmt = $pdo->prepare($sql);
	//$output = $stmt->fetchAll();
	try {
		$stmt->execute();
	}catch (Exception $e){
		return false;
	}
	return true;
}

function check_for_blog_table(){
	global $pdo;
	$sql = "SELECT 1 FROM blog_posts LIMIT 1";
	$stmt = $pdo->prepare($sql);
	try {
		$stmt->execute();
	}catch (Exception $e){
		return false;
	}
	return true;
}

function make_user_table(){
	global $pdo;
	$sql = "CREATE TABLE users(
		user_id serial PRIMARY KEY,
		username varchar(30),
		email varchar(254),
		password varchar(128),
		img_url text
	)";
	$stmt = $pdo->prepare($sql);
	$stmt->execute();
}

function make_blog_table(){
	global $pdo;
	$sql = "CREATE TABLE blog_posts(
		post_id serial PRIMARY KEY,
		author_id integer,
		post_reply integer,
		title varchar(30),
		content text,
		created_at timestamp(0) DEFAULT CURRENT_TIMESTAMP
	);";
	$stmt = $pdo->prepare($sql);
	$stmt->execute();
}

function connect(string $servertype, string $host,string $port, string $db, string $user, string $password): PDO
{
	try{
		$dsn = "$servertype:host=$host;port=$port;dbname=$db";

		//make a database connection
		return new PDO(
			$dsn,
			$user,
			$password,
			[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
		);
	}catch(PDOException $e){
		die($e->getMessage());
	}
}



try{
	$pdo = connect($servertype, $host,$port, $db, $user, $password);
	if(!check_for_user_table()){
		make_user_table();
	}
	if(!check_for_blog_table()){
		make_blog_table();
	}
	return $pdo;
} catch (Exception $e) {
	echo("Caught exception".$e->getMessage()."\n");
}







?>
