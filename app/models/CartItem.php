<?php
    namespace Models;
    class CartItem{
        private int $id;
        private string $name;
        private array $selectedOptions; //[oid=>quantity]
        private array $availableOptionInfo; //規格id=>['name'=>,'price'=>,'stock'=>,'img'=>]

        public function __construct($data){
            $this->id= $data['id'];
            $this->name= $data['name'];
            $this->selectedOptions= $data['selectedOptions'];
            $this->availableOptionInfo= $data['availableOptionInfo']; 
        }
        public function get($attr){
            if(is_array($this->$attr)) return $this->$attr ?? [];
            return $this->$attr ?? null;
        }
        public function getOptionQuantity($option){
            return $this->selectedOptions[$option] ?? null;
        }
        public function getSelectedPrice(){
            $totalPrice= 0;
            foreach($this->selectedOptions as $oid=>$quantity){
                $totalPrice+= $this->availableOptionInfo[$oid]['price']*$quantity;
            }
            return $totalPrice;
        }
        public function changeOption(){

        }
        public function addOption(){

        }
        public function set($attr,$value){
            $this->$attr= $value;
        }

    }
?>