<?php
echo('
  <script type="importmap">
    {
      "imports": {
      "three": "https://cdn.jsdelivr.net/npm/three@0.188.0/build/three.module.js",
      "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.188.0/examples/jsm/"
      }
    }
  </script>
  <script src = "'. $_SERVER['DOCUMENT_ROOT']. '/js/3dtest.js' . '"></script>
  <div>
    <H3>Welcome The 3D Test Page</H3>
    </p>this is the test page for 3d models</p>
  </div>
  <div style="Height:100px;" id="3D">
  </div>
');
?>
