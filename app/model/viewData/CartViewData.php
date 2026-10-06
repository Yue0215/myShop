<?php
    namespace Model\ViewData;

    use Repository\CartRepository;

    class CartViewData{
        public static function cart(CartRepository $cr){
            $nowCart= $cr->getNowCartInfo();
            $cart= $cr->getCart($nowCart);
            // $cartItemQuantity= array_sum(array_map('count',$nowCart));
            $cartItems= $cart->getCartItems();
            $totalPrice= $cart->getCartPrice();
            return ['cartItems'=>$cartItems,'totalPrice'=>$totalPrice];
        }
    }
?>