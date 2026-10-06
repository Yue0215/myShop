<?php
    namespace Models;

    use Models\memberStatus;

    class MemberSimplified{
        private int $id;
        private string $account;
        private memberStatus $status;
        private ?string $img;

        public function __construct($data){
            $this->id= $data['id'];
            $this->account= $data['account'];
            $this->status= $data['status'];
            $this->img= $data['img'];
        }
        public function get($attr){
            if($this->$attr instanceof \BackedEnum){
                return $this->$attr->value??'';
            }else{
                if(is_array($this->$attr)) return $this->$attr ?? [];
                return $this->$attr ?? null;
            }
        }
    }
?>