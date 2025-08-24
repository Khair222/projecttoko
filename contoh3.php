<?php
$mobil = array("toyota", "honda", "suzuki");

echo "mobil pertama adalah $mobil[0], <br> ";


for($i=0; $i< count($mobil); $i++){
    echo "mobil dengan index $i adalah $mobil[$i].<br>";
}

echo "<hr>";

echo"pilih mobil <select>";
for($i=0; $i<count($mobil); $i++){
    echo "<option>$mobil[$i]</option>";
}
  
echo"</select>";