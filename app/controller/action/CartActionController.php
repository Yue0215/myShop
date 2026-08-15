<?php
    namespace Controller\Action;
    
    use Http\Session;
    // use Model\Product;
    use Repository\ProductRepository;
    use Model\Member;
    require_once BASE_PATH.'/app/middleware/auth.php';
    
    
    class CartActionController{
        private Product $product;
        private Member $member;
        public function __construct(ProductRepository $pr,Member $member){
            $this->pr= $pr;
            $this->member= $member;
        }
        private function priorCheck($param){
            //若無任一資料則終止處理
            if(!isset($param['type']) || !isset($param['updateTime']) || !isset($param['cartItems'])){
                header('Content-Type: application/json');
                echo json_encode(['status'=>false]);
                exit;
            }
            $updateTime= (Session::get('updateTime')!==null)? Session::get('updateTime') : 0;
            //若為延遲請求則終止處理
            if((int)($param['updateTime'])<$updateTime){
                header('Content-Type: application/json');
                echo json_encode(['status'=>false]);
                exit;
            }
        }
        //將重複品項數量合併
        public  function sortCart($cart){
            $sortCart= [];
            foreach($cart as $c){
                $key= $c['item'];
                $quantity= (int)$c['quantity'];
                if(isset($sortCart[$key])){
                    $sortCart[$key]['quantity']+= $quantity;
                }else{
                    $sortCart[$key]= ['item'=>$key ,'quantity'=>$quantity];
                }
            }
            return array_values($sortCart);
        }
        //檢查資料庫是否存在此商品並添加金額
        public function checkDBInfo($cart){ //cart= [ ['item'=>'pid,oid','quantity'=>] ]
            $items= [];
            $pids= [];
            foreach($cart as $c){
                [$pid,$oid]= explode(',',$c['item']);
                $pids[]= $pid;
                $items[$oid]= ['pid'=>$pid, 'quantity'=>(int)$c['quantity']];
            }
            // $info= array_column( $this->product->getOptByIds(['id','product_id','price'], array_keys($items)) ,null,'id');
            // $checkedCart= [];
            // $totalPrice= 0;
            // foreach($items as $oid=>['pid'=>$pid, 'quantity'=>$quantity]){
            //     if(isset($info[$oid]) && $info[$oid]['product_id']==$pid){
            //         $price= $info[$oid]['price'] * $quantity;
            //         $checkedCart[]= ['item'=>"$pid,$oid", 'quantity'=>$quantity, 'price'=>$price];
            //         $totalPrice+= $price;
            //     }
            // }
            // return [$checkedCart, $totalPrice];

            $productInfo= $this->pr->getByIds($pids);
            $checkedCart= [];
            $totalPrice= 0;
            foreach($items as $oid=>['pid'=>$pid, 'quantity'=>$quantity]){
                if(isset($productInfo[$pid]) && $productInfo[$pid]->getOptionById($oid)!==null){
                    $price= $productInfo[$pid]->getOptionById($oid)->get('price') * $quantity;
                    $checkedCart[]= ['item'=>"$pid,$oid", 'quantity'=>$quantity, 'price'=>$price];
                    $totalPrice+= $price;
                }
            }
            return [$checkedCart, $totalPrice];

        }
        private function syncCart($updateTime,$cart,$totalPrice){
            Session::set('updateTime', $updateTime);
            Session::set('cartItems', $cart);
            Session::set('totalPrice', $totalPrice);
            if(Session::get('status')===true && Session::get('role')=== 'member'){
                $this->member->updateInfoById(Session::get('user_id'),['cart_item'=>json_encode($cart), 'cart_price'=>$totalPrice]);
                extendAuth('member');
            }else if(Session::get('status')===false || Session::get('status')===null){
                extendAuth('visitor');
            }
        }    
        public function saveCartA($param){
            $this->priorCheck($param);
            if(count(json_decode($param['cartItems'], true))<1){
                header('Content-Type: application/json');
                echo json_encode(['status'=>true]);
                exit;
            }            
            $c= ((Session::get('cartItems')!==null)? array_merge(Session::get('cartItems'), json_decode($param['cartItems'], true)) : json_decode($param['cartItems'], true));
            [$cart, $totalPrice]= $this->checkDBInfo($this->sortCart($c));
            $this->syncCart((int)$param['updateTime'],$cart,$totalPrice);
            header('Content-Type: application/json');
            echo json_encode(['status'=>true]);
        }
        public function saveCartW($param){
            $cart= [];
            $totalPrice= 0;
            $this->priorCheck($param);
            if(count(json_decode($param['cartItems'], true))>=1){
                [$cart, $totalPrice]= $this->checkDBInfo( $this->sortCart(json_decode($param['cartItems'], true)) );
            }
            $this->syncCart((int)$param['updateTime'],$cart,$totalPrice);
            header('Content-Type: application/json');
            echo json_encode(['status'=>true]);
        }
    }

?>