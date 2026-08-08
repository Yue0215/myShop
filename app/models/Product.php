<?php
    namespace Models;

    use Support\Util;
    use Models\ProductOption;

    require_once 'ProductEnum.php';   
    


    class Product{
        private int $id;
        private string $name;
        private string $searchWords;
        private Status $status;
        private Category $category;
        private ShippingType $shippingType;
        private string $origin;
        private string $manufacturer;
        private string $description;
        private array $imgs;
        private array $productOption;

        public function __construct($data){
            $this->id= $data['id'];
            $this->name= $data['name'];
            $this->searchWords= $data['searchWords'];
            $this->status= $data['status'];
            $this->category= $data['category'];
            $this->shippingType= $data['shippingType'];
            $this->origin= $data['origin'];
            $this->manufacturer= $data['manufacturer'];
            $this->description= $data['description'];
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