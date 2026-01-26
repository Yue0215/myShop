<?php
    $pw= "ncSweetUE";
    $hashedPassword= password_hash($pw,PASSWORD_DEFAULT);
    echo $hashedPassword;
    echo "<br>";
    echo password_verify($pw, $hashedPassword)
?> 