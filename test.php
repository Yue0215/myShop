<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="share/state.php?type=login" method="post">
        <input type="text" name="account" id="">
        <input type="text" name="password" id="">
        <button type="submit">submit</button>
    </form>
    <?php
        $id= 2;
        $link= new mysqli('localhost','root','','shop_info',3306);
        $stmt= $link->prepare("SELECT id,option_name,price FROM `product_option` WHERE product_id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $result= $stmt->get_result();
        while($oItem= $result->fetch_assoc()){
            echo $oItem["option_name"];
        }
    ?> 
</body>
</html>
