<?php
    use Src\Http\Session;
    //若未登入則重新導向
    if(Session::get('state')!==true) header('Location: '.BASE_URL.'auth'); 
?>
<header>
    <?php
        use Src\Core\Database;
        require_once(BASE_PATH.'/view/partial/navbar.php');
        $db= new Database();
    ?>
</header>
<main>
    <button type="button" data-action="logout">logout</button>
</main>
<?php 
    require_once(BASE_PATH.'/view/partial/footer.php');
?>

