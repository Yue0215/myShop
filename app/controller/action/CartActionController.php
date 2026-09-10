<?php
    namespace Controller\Action;
    
    use Repository\CartRepository;
    
    //前端傳入資料格式: [ item:['pSessionroduct_id,option_id'], quantity:quantity ]
    //處理後格式: [ product_id=>[ option_id=>quantity ] ]

    class CartActionController{
        private CartRepository $cr;
        public function __construct(CartRepository $cr){
            $this->cr= $cr;
        }
        private function priorCheck($param){
            //若無任一資料則終止處理
            if(!isset($param['type']) || !isset($param['updateTime']) || !isset($param['cartItems'])){
                header('Content-Type: application/json');
                echo json_encode(['status'=>false]);
                exit;
            }
        }
        private function sortNewInfo($infoList){
            if(empty($infoList)) return [];
            $sortedInfoList= [];
            foreach($infoList as $info){
                if((int)$info['quantity']===0) continue;
                [$pid,$oid]= explode(',',$info['item']);
                $sortedInfoList[$pid]= [$oid=>(int)$info['quantity']];
            }
            return $sortedInfoList;
        }
        public function saveCartA($param){
            
            $this->priorCheck($param);
            $newCartItemInfo= $this->sortNewInfo(json_decode($param['cartItems'], true));
            $this->cr->cartAddNew($newCartItemInfo);
            header('Content-Type: application/json');
            echo json_encode(['status'=>true]);
        }

        public function saveCartW($param){
            $this->priorCheck($param);
            $cart= $this->sortNewInfo(json_decode($param['cartItems'], true));
            $this->cr->save($cart);
            header('Content-Type: application/json');
            echo json_encode(['status'=>true]);
        }
    }

?>