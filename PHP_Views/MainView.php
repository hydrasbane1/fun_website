<!DOCTYPE html>
<html>
	<head>
		<link rel="stylesheet" href="../styles/default_styles.css">
		<script type="text/javascript" src="../js/index.js"></script>
		<meta http-equiv="Cache-Control" content="no-store"/>
		<?php include($_SERVER["DOCUMENT_ROOT"]."/PhP_modules/Menubar.php")?>
	</head>
	<body>
		<div id=titleBar>
			<a href="index"><H1>Hydra's Rest</H1></a>
			<div class = "login">
				<?php include($_SERVER["DOCUMENT_ROOT"]."/PhP_modules/loginPage.php")?>
			</div>
		</div>


		<?php echo($mainBar->print()); ?>

		<div id=MainContent>

			<?php echo($sideBar->print());?>

			<div id="mainText">
					<?php include $content; ?>
			</div>
		</div>
	</body>
</html>
