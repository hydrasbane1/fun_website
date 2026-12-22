<?PHP
$UID = -1;
require_once($_SERVER["DOCUMENT_ROOT"].'/PhP_modules/SessionHandler.php');
$request = $_SERVER['REQUEST_URI'];

$Folder = '/PHP_Views/';
$Modules = '/PhP_modules/';
//echo($request);
$subRequest= explode("/",$request);
//echo($subRequest[1]);
switch ($subRequest[1]) {
	case 'aboutMe':
			//echo(__DIR__.$Folder.'\3DTesting.php');
			$content  = __DIR__.$Modules.'aboutMeModule.php';
			require __DIR__.$Folder.'MainView.php';
			break;
	case '3DTesting':
			//echo(__DIR__.$Folder.'\3DTesting.php');
			$content = __DIR__.$Modules.'3DTestingModule.php';
			require __DIR__.$Folder.'MainView.php';
			break;
	case 'VampireFanPage':
			//echo(__DIR__.$Folder.'\VampireFanPage.php');
			require __DIR__.$Folder.'VampireFanPage.php';
			break;
	case 'User_Info':
			//echo(__DIR__.$Folder.'\User_Info.php');
			$content = __DIR__.$Modules.'UserInfoModule.php';
			require __DIR__.$Folder.'mainView.php';
			break;
	case 'regPage':
			//echo(__DIR__.$Folder.'\regPage.php');
			$content =  __DIR__.$Folder.'regPage.php';
			require __DIR__.$Folder.'mainView.php';
			break;
	case 'Blog':
			$UID = $subRequest[2];
			(int) $UID;
			$content  = __DIR__.$Modules.'Blog.php';
			require __DIR__.$Folder.'mainView.php';
			break;
	default:
		$content = __DIR__.$Modules.'HomeModule.php';
		require __DIR__.$Folder.'MainView.php';
}

?>
