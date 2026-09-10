<?php
    namespace Controller\Action;
    
    use Core\Database;
    use Service\AuthProcessing;
    
    use Http\Cookie;
    use Http\Session;
    use Repository\MemberRepository;

    use Model\Member;
    use Model\Product;    

    class AuthActionController{
        private MemberRepository $mr;
        private AuthProcessing $ap;
        public function __construct(AuthProcessing $ap,MemberRepository $mr){
            $this->mr= $mr;
            $this->ap= $ap;
        }
        // public static function check(){
            
        //     if(Session::get('status')===true){
        //         //超過登入時效 或 管理者1小時/會員12小時內沒有任何動作即登出
        //         if(Session::get('timeout')<=time() || ((Session::get('role')==='member' && time()-Session::get('last_activity')>43200) || (Session::get('role')==='manager' && time()-Session::get('last_activity')>3600))){ 
        //             self::logout();
        //             echo json_encode(['status'=>false]);
        //         }else{
        //             //否則更新上次活動時間
        //             if(time()-Session::get('last_activity')>60){
        //                 Session::set('last_activity',time());
        //             }
        //             echo json_encode(['status'=>true]);
        //         }
        //     }else{
        //         echo json_encode(['status'=>false]);
        //     }
        // }
        //會員登入成功後將資料同步
        // private function syncInfo($info){
        //     //非新註冊帳號需取得資料庫紀錄同步前端
        //     $savedRecord= (!empty($info['saved_item'])? json_decode($info['saved_item'],true) : []);
        //     $savedNew= Cookie::get('savedItems')??[];
        //     $saved= array_unique(array_merge($savedRecord,$savedNew));
            
        //     $cartRecord= (!empty($info['cart_item'])? json_decode($info['cart_item'],true) : []);
        //     $cartNew= (!empty(Session::get('cart'))? Session::get('cart') : []);
        //     $cart= $nowCart= [];
        //     if(!empty($cartRecord)){
        //         [$cart,$nowCart]= $this->sortCart($cartRecord,$cartNew);
        //     }else{
        //         $cart= $nowCart= [];
        //     }

        //     Cookie::set('savedItems', $saved, time()+60*60*24*30, path:'/', httponly:true);
        //     Session::set('updateTime', time());
        //     Session::set('cart', $cart);

        //     session_regenerate_id(true);
        //     Session::set('status',true);
        //     Session::set('role','member');
        //     Session::set('user_id',$info['id']);
        //     Session::set('last_activity',time());
        //     Session::set('timeout', time()+CLIENT_AUTH_LIMIT_TIME);

        //     //記錄至資料庫
        //     $sql= 'UPDATE member SET saved_item=?, cart_item=? WHERE id=?';
        //     $params= [json_encode($saved), json_encode($cart), $info['id']];
        //     $this->dblink->execute($sql,'ssi',$params);

        //     return $nowCart;
        // }
        // private function sortCart($cart,$newData){ //[ productId=>[optionId=>quantity] ]
        //     foreach($newData as $pid=>$selectedOptions){
        //         foreach($selectedOptions as $oid=>$info){
        //             if(isset($cart[$pid][$oid])){
        //                 $cart[$pid][$oid]+= 1;
        //             }else if(isset($cart[$pid])){
        //                 $cart[$pid][$oid]= 1;
        //             }else{
        //                 $cart[$pid]= [$oid=> 1];
        //             }
        //         }
        //     }
        //     $nowCart= [];
        //     foreach($cart as $pid=>$selectedOptions){
        //         foreach($selectedOptions as $oid=>$info){
        //             $nowCart[]= "$pid,$oid";
        //         }
        //     }
        //     return [$cart, $nowCart];
        // }


        public function login($param){
            // echo 'param=';
            // var_dump($param);
            header('Content-Type: application/json');
            echo $this->ap->login($param['account'],$param['password']);
        }


        public function register($param){
            echo 'praram= ';
            var_dump($param);
            // header('Content-Type: application/json');
            // echo $this->ap->register($param['account'],$param);
        }


    
        // //帳號資訊檢查
        // private function loginCheck($account,$pwd){
        //     if($account===MANAGER_ACCOUNT && $pwd===MANAGER_PASSWORD){
        //         return ['status'=>true, 'role'=>'manager'];
        //     }else{
        //         $info= $this->member->getInfoByName(['id','account','password','user_id','saved_item','cart_item','cart_price'],$account);
        //         if(count($info)<1){
        //             return ['status'=>false,'type'=>'notExists'];
        //         }else if(count($info)>1){
        //             return ['status'=>false,'type'=>'exception'];
        //         }
        //         if(password_verify($pwd,$info[0]['password'])){
        //             return ['status'=>true,'role'=>'member','info'=>['user_id'=>$info[0]['id'], 'saved_item'=>$info[0]['saved_item'], 'cart_item'=>$info[0]['cart_item'], 'cart_price'=>$info[0]['cart_price']]];
        //         }else{
        //             return ['status'=>false,'type'=>'wrongPwd'];
        //         }
        //     }
        // }
        // //會員登入成功後將資料同步
        // private function syncInfo($info,$isNew=false){
        //     $saved= $cart= [];
        //     $cartPrice= 0; 
        //     //非新註冊帳號需取得資料庫紀錄
        //     if(!$isNew){
        //         $savedRecord= (!empty($info['saved_item'])? json_decode($info['saved_item'],true) : []);
        //         $savedNew= (!empty(Cookie::get('savedItems'))? Cookie::get('savedItems') : []);
        //         $saved= array_unique(array_merge($savedRecord,$savedNew));
                
        //         $cartRecord= (!empty($info['cart_item'])? json_decode($info['cart_item'],true) : []);
        //         $cartNew= (!empty(Session::get('cart'))? Session::get('cart') : []);
        //         if(!empty($cartRecord)){
        //             [$cart,$cartPrice]= $this->sortCart((array_merge($cartRecord,$cartNew)));
        //         }else{
        //             $cart= [];
        //         }

        //         Cookie::set('savedItems', $saved, time()+60*60*24*30, path:'/', httponly:true);
        //         Session::set('updateTime', time());
        //         Session::set('cart', $cart);
        //     }
        //     session_regenerate_id(true);
        //     Session::set('status',true);
        //     Session::set('role','member');
        //     Session::set('user_id',(int)$info['user_id']);
        //     Session::set('last_activity',time());
        //     Session::set('timeout', time()+CLIENT_AUTH_LIMIT_TIME);
        // }
        // private function sortCart($cart){
        //     $sortCart= [];
        //     foreach($cart as $c){
        //         $key= $c['item'];
        //         $quantity= (int)$c['quantity'];
        //         if(isset($sortCart[$key])){
        //             $sortCart[$key]['quantity']+= $quantity;
        //         }else{
        //             $sortCart[$key]= ['item'=>$key ,'quantity'=>$quantity];
        //         }
        //     }
        //     $items= [];
        //     foreach(array_values($sortCart) as $c){
        //         [$pid,$oid]= explode(',',$c['item']);
        //         $items[$oid]= ['pid'=>$pid, 'quantity'=>(int)$c['quantity']];
        //     }
        //     $info= array_column( $this->product->getOptByIds(['id','product_id','price'], array_keys($items)) ,null,'id');
        //     $checkedCart= [];
        //     $totalPrice= 0;
        //     foreach($items as $oid=>['pid'=>$pid, 'quantity'=>$quantity]){
        //         if(isset($info[$oid]) && $info[$oid]['product_id']==$pid){
        //             $price= $info[$oid]['price'] * $quantity;
        //             $checkedCart[]= ['item'=>"$pid,$oid", 'quantity'=>$quantity, 'price'=>$price];
        //             $totalPrice+= $price;
        //         }
        //     }
        //     return [$checkedCart, $totalPrice];
        // }

        // public function login($param){
        //     $result= $this->loginCheck($param['account'],$param['password']);
        //     if($result['status']){
        //         if($result['role']==='manager'){
        //             Session::set('status',true);
        //             Session::set('role','manager');
        //             Session::set('user_id',0);
        //             Session::set('last_activity',time());
        //             Session::set('timeout', time()+MANAGER_AUTH_LIMIT_TIME);
        //         }else{
        //             $this->syncInfo($result['info']);
        //         }
        //     }
        //     header('Content-Type: application/json');
        //     echo json_encode($result);
        // }
        // public function register($param){
        //     if(count($this->member->getInfoByName(['account'],$param['account']))>0){
        //         header('Content-Type: application/json');
        //         echo json_encode(['status'=>false,'type'=>'exists']);
        //     }else{
        //         $info= []; //account, password, phone, mail, birthday, saved_item, cart_item, cart_price
        //         $col= ['account','password','phone','mail','birthday'];
        //         foreach($col as $c){
        //             if(!empty($param[$c])){
        //                 if($c==='password'){
        //                     $info[$c]= password_hash($param[$c],PASSWORD_BCRYPT);
        //                 }else{
        //                     $info[$c]= $param[$c];
        //                 }
        //             }
        //         }
        //         $info= array_merge($info,['saved_item'=>Cookie::get('savedItems'), 'cart_item'=>Session::get('cartItems'), 'cart_price'=>(Session::get('cart_price')??0)]);            
        //         if($this->member->create($info)===1){
        //             $this->syncInfo(['user_id'=>( $this->member->getInfoByName(['id'],$param['account']) )[0]['id']], isNew:true);
        //             // var_dump($this->member->getInfoByName(['id'],$param['account'])[0]['id']);
        //             header('Content-Type: application/json');
        //             echo json_encode(['status'=>true]);
        //         }else{
        //             header('Content-Type: application/json');
        //             echo json_encode(['status'=>false,'type'=>'fail']);
        //         }
        //     }
        // }
        public function logout(){
            AuthProcessing::logout();
            header('Content-Type: application/json');
            echo json_encode(['status'=>true]);
        }
        public function check(){
            if(AuthProcessing::check()===true){
                header('Content-Type: application/json');
                echo json_encode(['status'=>true]);
            }else{
                header('Content-Type: application/json');
                echo json_encode(['status'=>false]);
            }
        }
    }
?>  