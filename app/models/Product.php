<?php
    namespace Models;

    use Models\ProductOption;
    require_once 'ProductEnum.php';

    class Product{
        private int $id;
        private string $name;
        private array $searchWords;
        private ProductStatus $status;
        private array $categories;
        private ShippingType $shippingType;
        private string $origin;
        private string $manufacturer;
        private string $description;
        private array $imgs;
        private array $productOptions;
        private \DateTime $createdTime;
        private \DateTime $updatedTime;

        public function __construct($data){
            $this->id= $data['id'];
            $this->name= $data['name'];
            $this->searchWords= $data['searchWords'];
            $this->status= $data['status'];
            $this->categories= $data['categories'];
            $this->shippingType= $data['shippingType'];
            $this->origin= $data['origin'];
            $this->manufacturer= $data['manufacturer'];
            $this->description= $data['description'];
            $this->imgs= $data['imgs'];
            $this->productOptions= $data['productOptions'];
            $this->createdTime= $data['createdTime'];
            $this->updatedTime= $data['updatedTime'];
        }
        public function get($attr){
            if($attr==='category'){
                return implode(',',array_map(fn($c)=>$c->value,$this->categories));
            }
            if($this->$attr instanceof \BackedEnum){
                return $this->$attr->value??'';
            }else if($this->$attr instanceof \DateTime){
                return $this->$attr->format('Y-m-d H:i:s');
            }else{
                if(is_array($this->$attr)) return $this->$attr ?? [];
                return $this->$attr ?: null;
            }
        }
        public function getOptionById($optId){
            $opts= array_values(array_filter($this->productOptions,fn($p)=>$p->get('id')===(int)$optId));
            if(count($opts)!==1) return null;
            return $opts[0];
        }
        public function getAllOptions(){
            $opts= [];
            foreach($this->productOptions as $p){
                $opts[$p->get('id')]= $p;
            }
            return $opts;
        }
        public function getFirstAvailableOption(){
            foreach($this->productOptions as $option){
                if($option->get('stock')>0) return $option->get('id');
            }
            return null;
        }
        public function getAllStatusOptions(){
            return array_column(ProductStatus::cases(),'value');
        }
        public function getAllCategoryOptions(){
            return array_column(Category::cases(),'value');
        }
        public function getAllShippingTypeOptions(){
            return array_column(ShippingType::cases(),'value');
        }
        public function editAttribute(){
        }
        public function addOption(){
        } 
        public function deleteOption(){
        } 

    }
?>