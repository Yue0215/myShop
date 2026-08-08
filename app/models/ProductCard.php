<?php
    namespace Models;

    use Support\Util;
    use Models\ProductOption;

    require_once 'ProductEnum.php';   
    

    class ProductCard{
        private int $id;
        private string $name;
        private Status $status;
        private array $imgs;
        private array $priceRange;
        private array $productOption;

        public function __construct($data){
            $this->id= $data['id'];
            $this->name= $data['name'];
            $this->status= $data['status'];
            $this->priceRange= $data['priceRange'];
            $this->imgs= $data['imgs'];
            $this->productOption= $data['productOption'];
        }
        public function getAttribute($attr){
            if(is_array($this->$attr)) return $this->$attr ?? [];
            return $this->$attr ?: null;
        }

        public function editAttribute(){
        }
        public function addOption(){
        } 
        public function deleteOption(){
        } 

    }
?>