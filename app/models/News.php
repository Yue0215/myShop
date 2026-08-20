<?php
    namespace Models;
    require_once 'NewsEnum.php';
    
    class News{
        private int $id;
        private newsStatus $status;
        private string $title;
        private string $hashtag;
        private string $content;
        private \DateTime $launchTime;
        private string $img;

        public function __construct($data){
            $this->id= $data['id'];
            $this->status= $data['status'];
            $this->title= $data['title'];
            $this->hashtag= $data['hashtag'];
            $this->content= $data['content'];
            $this->launchTime= $data['launchTime'];
            $this->img= $data['img'];
        }
        public function get($attr){
            if($this->$attr instanceof \BackedEnum){
                return $this->$attr->value??'';
            }else if($this->$attr instanceof \DateTime){
                return $this->$attr->format('Y-m-d');
            }else{
                if(is_array($this->$attr)) return $this->$attr ?? [];
                return $this->$attr ?? null;
            }
        }
    }
?>