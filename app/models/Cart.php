<?php
    namespace Models;

    use Models\CartItem;
    class Cart{
        private array $cartItems;
        private int $totalPrice;
        private int $purchasebleItemQuantity;

        public function __construct($cartItems){
            $this->cartItems= $cartItems;
            $this->updateCartInfo();
        }
        public function updateCartInfo(){
            $purchasebleItemQuantity= 0;
            $totalPrice= 0;
            foreach($this->cartItems as $pid=>$cartItem){
                $selectedOptions= $cartItem->get('selectedOptions');
                $purchasebleItemQuantity+= count($selectedOptions);
                $totalPrice+= $cartItem->getSelectedPrice();
            }
            $this->purchasebleItemQuantity= $purchasebleItemQuantity;
            $this->totalPrice= $totalPrice;
        }

        public function getCartItems(){
            return $this->cartItems;
        }
        public function getPurchasebleItemQuantity(){
            return $this->purchasebleItemQuantity;
        }
        public function getCartItem($id){
            return $this->cartItems[$id];
        }
        public function getCartPrice(){
            return $this->totalPrice;
        }
        public function addNew($pid,$info){
            $this->cartItems[$pid]= $info;
            $this->updateCartInfo();
        }
        public function changeOption(){

        }
        public function addOption(){

        }
        public function editQuantity(){

        }

    }
?>