<?php
    namespace Controller\Action;
    
    use Service\SavedItemProcessing;

    Class SaveActionController{
        private SavedItemProcessing $sip;
        public function __construct(SavedItemProcessing $sip){
            $this->sip= $sip;
        }
        public function add($param){
            if(empty($param['savedItem']) || !ctype_digit($param['savedItem'])){
                header('Content-Type: application/json');
                echo json_encode(['status'=>false]);
                exit;
            }
            $this->sip->add((int)$param['savedItem']);
            header('Content-Type: application/json');
            echo json_encode(['status'=>true]);
        }
        public function remove($param){
            if(empty($param['savedItem']) || !ctype_digit($param['savedItem'])){
                header('Content-Type: application/json');
                echo json_encode(['status'=>false]);
                exit;
            }
            $this->sip->remove((int)$param['savedItem']);
            header('Content-Type: application/json');
            echo json_encode(['status'=>true]);
        }
        public function show(){
            $this->sip->show();
        }
    }
?>