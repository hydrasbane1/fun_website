<div>
  <H3>Welcome to hydra's rest</H3>
  </p>Sit down, take a rest! this is a site I created to have a fun website I can mess with an modify so the place may change a bit but thats a part of the fun! take a look at my "about me" if you would like to know more!</p>
</div>
<div>
  <H3>here is your user ID</H3>
  <p>your user ID is: <?php echo($User[0]);?></p>
  <p>your name is: <?php echo($User[1]);?>
  </p>
</div>
<div>
  <H3>here is the URL file path</H3>
  <p>your file path is:
    <?php foreach($_SESSION as $x => $y){
      echo "$x: $y <br>";
    }
    ?>
    checking for tables:
    <?php if(check_for_user_table()){echo("true");}else{echo("false");}; ?>
  </p>
</div>
