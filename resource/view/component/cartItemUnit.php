<?php
    use Support\Util;
    $pid= $cartItem->get('id');
    $name= Util::escape($cartItem->get('name'));
    $selectedOptions= $cartItem->get('selectedOptions');
    $availableOptionInfo= $cartItem->get('availableOptionInfo');
?>
<div class="col cartItem position-relative" data-id="<?=$pid?>">
<?php
    foreach($selectedOptions as $option=>$quantity){
        $imgPath= Util::escape($availableOptionInfo[$option]['img']);
        $optName= Util::escape($availableOptionInfo[$option]['name']);
        $price= $availableOptionInfo[$option]['price']*$quantity;
        $stock= $availableOptionInfo[$option]['price'];
        require 'cartItemDetail.php';
    }
?>
</div>

        
    
