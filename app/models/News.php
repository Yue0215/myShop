<?php
    namespace Models;
    require_once 'NewsEnum.php';
    
    use Support\Util;

    class News{
        private int $id;
        private string $title;
        private NewsStatus $status;
        private string $img;
        private string $hashtag;
        private string $content;
        private ?\DateTime $launchedTime;
        private ?\DateTime $removedTime;
        private \DateTime $createdTime;
        private \DateTime $updatedTime;

        public function __construct($data){
            $this->id= $data['id'];
            $this->status= $data['status'];
            $this->title= $data['title'];
            $this->hashtag= $data['hashtag'];
            $this->content= $data['content'];
            $this->launchedTime= $data['launchedTime'];
            $this->removedTime= $data['removedTime'];
            $this->createdTime= $data['createdTime'];
            $this->updatedTime= $data['updatedTime'];
            $this->img= $data['img'];
        }
        public function get($attr){
            if($this->$attr instanceof \BackedEnum){
                return $this->$attr->value??'';
            }else if($this->$attr instanceof \DateTime){
                return $this->$attr->format('Y-m-d H:i:s');
            }else{
                if(is_array($this->$attr)) return $this->$attr ?? [];
                return $this->$attr ?? null;
            }
        }
        public function getAllAvailableStatus($nowStatus){
            $allStatus= array_column(NewsStatus::cases(),'value','name');
            // Util::record('test','allStatus= '.json_encode($allStatus)."\n now= $nowStatus");
            if(NewsStatus::from($nowStatus)->name!=='NOT_YET'){
                unset($allStatus['NOT_YET']);
            }
            return array_values($allStatus);
            // return [];
        }
        public static function getAllStatus(){
            return array_column(NewsStatus::cases(),'value','name');
        }
    }
?>