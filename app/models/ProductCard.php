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
        private array $productOptions;

        public function __construct($data){
            $this->id= $data['id'];
            $this->name= $data['name'];
            $this->status= $data['status'];
            $this->priceRange= $data['priceRange'];
            $this->imgs= $data['imgs'];
            $this->productOptions= $data['productOptions'];
        }
        public function get($attr){
            if($this->$attr instanceof \BackedEnum){
                return $this->$attr->value??'';
            }else{
                if(is_array($this->$attr)) return $this->$attr ?? [];
                return $this->$attr ?: null;
            }
        }
        public function getFirstAvailableOption(){
            foreach($this->productOptions as $option){
                if($option->get('stock')>0) return $option->get('id');
            }
            return null;
        }

        public function editAttribute(){
        }
        public function addOption(){
        } 
        public function deleteOption(){
        } 

    }
?>