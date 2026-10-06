<?php
    namespace Models;
    
    use Models\memberStatus;

    class Member{
        private int $id;
        private string $account;
        private string $password;
        private memberStatus $status;
        private ?string $statusChangeReason;
        private ?string $img;
        private ?string $phone;
        private ?string $mail;
        private bool $isMailVerify;
        private ?\DateTime $birthday;
        private ?array $savedItems; //[productId]
        private ?array $cart; //[ productId=>[optionId=>quantity] ]
        private ?string $pickInfo; //待處理
        private ?string $managerNote;
        private \DateTime $createdTime;

        public function __construct($data){
            $this->id= $data['id'];
            $this->account= $data['account'];
            $this->password= $data['password'];
            $this->status= $data['status'];
            $this->statusChangeReason= $data['statusChangeReason'];
            $this->img= $data['img'];
            $this->phone= $data['phone'];
            $this->mail= $data['mail'];
            $this->isMailVerify= $data['isMailVerify'];
            $this->birthday= $data['birthday'];
            $this->savedItems= $data['savedItems'];
            $this->cart= $data['cart'];
            $this->pickInfo= $data['pickInfo'];
            $this->managerNote= $data['managerNote'];
            $this->createdTime= $data['createdTime'];
        }
        public function get($attr){
            if($this->$attr instanceof \BackedEnum){
                return $this->$attr->value??'';
            }else if($this->$attr instanceof \DateTime){
                // return '日期';
                return $this->$attr->format('Y-m-d');
            }else{
                if(is_array($this->$attr)) return $this->$attr ?? [];
                return $this->$attr ?? null;
            }
        }
    }
?>