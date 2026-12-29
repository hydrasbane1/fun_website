<!DOCTYPE html>
<html>
	<head>
		<link rel="stylesheet" href="../styles/default_styles.css">
		<script type="text/javascript" src="../js/index.js"></script>
		<meta http-equiv="Cache-Control" content="no-store"/>
		<?php
			include($_SERVER["DOCUMENT_ROOT"]."/PhP_modules/Menubar.php");

			$MainArray = array(
					//new menuItem("vtm fan page","VampireFanPage"),
					//new menuItem("3D Testing","3DTesting"),
					new menuItem("about me!","/aboutMe"),
					new menuItem("Create Account","/regPage"),
					new menuItem("My Blog","/Blog/1")
			);
			$sideArray = array(
					new menuItem("BROKEN","/VampireFanPage"),
					new menuItem("3D test","/3DTesting"),
					new menuItem("AboutMe","/aboutMe"),
					new menuItem("REGPAGE","/regPage")
			);

			$mainBar = new menuBar($MainArray,"menuBar");
			$sideBar = new menuBar($sideArray,"sideBar");
		?>
	</head>
	<body>
		<div id=titleBar>
			<a href="/index"><H1>Hydra's Rest</H1></a>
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
