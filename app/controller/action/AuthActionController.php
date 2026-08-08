<?php
    namespace Controller\Action;
    
    use Core\Database;
    use Http\Cookie;
    use Http\Session;
    use Model\Member;
    use Model\Product;
    require_once BASE_PATH.'/app/middleware/auth.php';
    

    class AuthActionController{
        private Member $member;
        private Product $product;
        public function __construct(Member $member,Product $product){
            $this->member= $member;
            $this->product= $product;
        }
        //帳號資訊檢查
        private function loginCheck($account,$pwd){
            if($account===MANAGER_ACCOUNT && $pwd===MANAGER_PASSWORD){
                return ['status'=>true, 'role'=>'manager'];
            }else{
                $info= $this->member->getInfoByName(['id','account','password','user_id','saved_item','cart_item','cart_price'],$account);
                if(count($info)<1){
                    return ['status'=>false,'type'=>'notExists'];
                }else if(count($info)>1){
                    return ['status'=>false,'type'=>'exception'];
                }
                if(password_verify($pwd,$info[0]['password'])){
                    return ['status'=>true,'role'=>'member','info'=>['user_id'=>$info[0]['id'], 'saved_item'=>$info[0]['saved_item'], 'cart_item'=>$info[0]['cart_item'], 'cart_price'=>$info[0]['cart_price']]];
                }else{
                    return ['status'=>false,'type'=>'wrongPwd'];
                }
            }
        }
        //會員登入成功後將資料同步
        private function syncInfo($info,$isNew=false){
            $saved= $cart= [];
            $cartPrice= 0; 
            //非新註冊帳號需取得資料庫紀錄
            if(!$isNew){
                $savedRecord= (!empty($info['saved_item'])? json_decode($info['saved_item'],true) : []);
                $savedNew= (!empty(Cookie::get('savedItems'))? Cookie::get('savedItems') : []);
                $saved= array_unique(array_merge($savedRecord,$savedNew));
                
                $cartRecord= (!empty($info['cart_item'])? json_decode($info['cart_item'],true) : []);
                $cartNew= (!empty(Session::get('cartItems'))? Session::get('cartItems') : []);
                if(!empty($cartRecord)){
                    [$cart,$cartPrice]= $this->sortCart((array_merge($cartRecord,$cartNew)));
                }else{
                    $cart= [];
                }

                Cookie::set('savedItems', $saved, time()+60*60*24*30, path:'/', httponly:true);
                Session::set('updateTime', time());
                Session::set('cartItems', $cart);
                Session::set('totalPrice', $cartPrice);
            }
            session_regenerate_id(true);
            Session::set('status',true);
            Session::set('role','member');
            Session::set('user_id',(int)$info['user_id']);
            Session::set('last_activity',time());
            Session::set('timeout', time()+CLIENT_AUTH_LIMIT_TIME);
        }
        private function sortCart($cart){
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
            $items= [];
            foreach(array_values($sortCart) as $c){
                [$pid,$oid]= explode(',',$c['item']);
                $items[$oid]= ['pid'=>$pid, 'quantity'=>(int)$c['quantity']];
            }
            $info= array_column( $this->product->getOptByIds(['id','product_id','price'], array_keys($items)) ,null,'id');
            $checkedCart= [];
            $totalPrice= 0;
            foreach($items as $oid=>['pid'=>$pid, 'quantity'=>$quantity]){
                if(isset($info[$oid]) && $info[$oid]['product_id']==$pid){
                    $price= $info[$oid]['price'] * $quantity;
                    $checkedCart[]= ['item'=>"$pid,$oid", 'quantity'=>$quantity, 'price'=>$price];
                    $totalPrice+= $price;
                }
            }
            return [$checkedCart, $totalPrice];
        }

        public function login($param){
            $result= $this->loginCheck($param['account'],$param['password']);
            if($result['status']){
                if($result['role']==='manager'){
                    Session::set('status',true);
                    Session::set('role','manager');
                    Session::set('user_id',0);
                    Session::set('last_activity',time());
                    Session::set('timeout', time()+MANAGER_AUTH_LIMIT_TIME);
                }else{
                    $this->syncInfo($result['info']);
                }
            }
            header('Content-Type: application/json');
            echo json_encode($result);
        }
        public function register($param){
            if(count($this->member->getInfoByName(['account'],$param['account']))>0){
                header('Content-Type: application/json');
                echo json_encode(['status'=>false,'type'=>'exists']);
            }else{
                $info= []; //account, password, phone, mail, birthday, saved_item, cart_item, cart_price
                $col= ['account','password','phone','mail','birthday'];
                foreach($col as $c){
                    if(!empty($param[$c])){
                        if($c==='password'){
                            $info[$c]= password_hash($param[$c],PASSWORD_BCRYPT);
                        }else{
                            $info[$c]= $param[$c];
                        }
                    }
                }
                $info= array_merge($info,['saved_item'=>Cookie::get('savedItems'), 'cart_item'=>Session::get('cartItems'), 'cart_price'=>(Session::get('cart_price')??0)]);            
                if($this->member->create($info)===1){
                    $this->syncInfo(['user_id'=>( $this->member->getInfoByName(['id'],$param['account']) )[0]['id']], isNew:true);
                    // var_dump($this->member->getInfoByName(['id'],$param['account'])[0]['id']);
                    header('Content-Type: application/json');
                    echo json_encode(['status'=>true]);
                }else{
                    header('Content-Type: application/json');
                    echo json_encode(['status'=>false,'type'=>'fail']);
                }
            }
        }
        public function logout(){
            logout();
            header('Content-Type: application/json');
            echo json_encode(['status'=>true]);
        }
        public function check(){
            if(checkAuth()===true){
                header('Content-Type: application/json');
                echo json_encode(['status'=>true]);
            }else{
                header('Content-Type: application/json');
                echo json_encode(['status'=>false]);
            }
        }
    }
?>  