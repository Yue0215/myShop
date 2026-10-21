<?php
    namespace Models;

    use Core\Database;
    require_once 'ProductEnum.php';

    class ProductOption{
        private int $id;
        private string $name;
        private ProductStatus $status;
        private string $size;
        private string $ingredient;
        private int $price;
        private int $stock;
        private ?\DateTime $launchedTime;
        private ?\DateTime $removedTime;
        private \DateTime $createdTime;
        private \DateTime $updatedTime;
        private array $imgs;

        public function __construct($data){
            $this->id= $data['id'];
            $this->name= $data['name'];
            $this->status= $data['status'];
            $this->size= $data['size'];
            $this->ingredient= $data['ingredient'];
            $this->price= $data['price'];
            $this->stock= $data['stock'];
            // $this->launchTime= $data['launchTime'];
            $this->launchedTime= $data['launchedTime'];
            $this->removedTime= $data['removedTime'];
            $this->createdTime= $data['createdTime'];
            $this->updatedTime= $data['updatedTime'];
            $this->imgs= $data['imgs'];
        }

        public function get($attr){
            if($this->$attr instanceof \BackedEnum){
                return $this->$attr->value??'';
            }else if($this->$attr instanceof \DateTime){
                return $this->$attr->format('Y-m-d  H:i:s');
            }else{
                if(is_array($this->$attr)) return $this->$attr ?? [];
                return $this->$attr ?? null;
            }
        }

        public function getAllStatusOptions(){
           return array_column(ProductStatus::cases(),'value');
        }

        public function hasImg(){
            return !empty($this->imgs);
        }

        public function editAttribute(){

        }
    }
?>