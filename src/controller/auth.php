<?php
    header('Content-Type: application/json'); 
    
    use Src\Core\Database;
    use Src\Http\Cookie;
    use Src\Http\Session;
    use Src\Model\Member;
    
    //登入資料保存時間限制
    $managerLimit= 300;
    $clientLimit= 300;
    $member= new Member(new Database());
    //若登入成功 儲存資訊state, role, user_id;

    //帳號資訊檢查
    function login($account,$pwd){
        //管理者帳號
        $root_account='root';
        $root_password='root123456';

        if($account===$root_account && $pwd===$root_password){
            return ['state'=>true, 'role'=>'manager'];
        }else{
            global $member;
            $info= $member->getInfoByName(['id','account','password','user_id','save_item','cart_item','cart_price'],$account);
            if(count($info)<1){
                return ['state'=>false,'type'=>'notExists'];
            }else if(count($info)>1){
                return ['state'=>false,'type'=>'exception'];
            }
            if(password_verify($pwd,$info[0]['password'])){
                return ['state'=>true,'role'=>'member','info'=>['user_id'=>$info[0]['id'], 'save_item'=>$info[0]['save_item'], 'cart_item'=>$info[0]['cart_item'], 'cart_price'=>$info[0]['cart_price']]];
            }else{
                return ['state'=>false,'type'=>'wrongPwd'];
            }
        }
    }
    //會員登入成功後將資料同步
    function syncInfo($info,$isNew=false){
        $saved= $cart= [];
        $cartPrice= 0; 
        //非新註冊帳號需取得資料庫紀錄
        if(!$isNew){
            $savedRecord= (!empty($info['save_item'])? json_decode($info['save_item'],true) : []);
            $savedNew= (!empty(Cookie::get('savedItems'))? Cookie::get('savedItems') : []);
            $saved= array_merge($savedRecord,$savedNew);
            
            $cartRecord= (!empty($info['cart_item'])? json_decode($info['cart_item'],true) : []);
            $cartNew= (!empty(Session::get('cartItems'))? Session::get('cartItems') : []);
            $cart= array_merge($cartRecord,$cartNew);

            $cartPriceRecord= (int)$info['cart_price'];
            $cartPriceNew= (!empty(Session::get('cart_price'))? Session::get('cart_price') : 0);
            $cartPrice= $cartPriceRecord+$cartPriceNew;

            Cookie::set('savedItems', $saved, time()+60*60*24*30, path:'/', httponly:true);
            Session::set('updateTime', time());
            Session::set('cartItems', $cart);
            Session::set('totalPrice', $cartPrice);
        }
        session_regenerate_id(true);
        Session::set('state',true);
        Session::set('role','member');
        Session::set('user_id',(int)$info['user_id']);
        global $clientLimit;
        Session::set('timeout',time()+$clientLimit);
    }

    $json= json_decode(file_get_contents('php://input'), true);
    $type= (isset($json['type']))?$json['type']:'check';
    $_SESSION['type']= $type;
    if($type==='login'){
        $result= login($json['account'],$json['password']);
        if($result['state']){
            if($result['role']==='manager'){
                Session::set('user_id',0);
                Session::set('timeout',time()+$managerLimit);
            }else{
                syncInfo($result['info']);
            }
        }
        echo json_encode($result);
    }else if($type==='register'){
        if(count($member->getInfoByName(['account'],$json['account']))>0){
            echo json_encode(['state'=>false,'type'=>'exists']);
        }else{
            $info= []; //account, password, phone, mail, birthday, save_item, cart_item, cart_price
            $col= ['account','password','phone','mail','birthday'];
            foreach($col as $c){
                if(!empty($json[$c])){
                    if($c==='password'){
                        $info[$c]= password_hash($json[$c],PASSWORD_BCRYPT);
                    }else{
                        $info[$c]= $json[$c];
                    }
                }
            }
            $info= array_merge($info,['save_item'=>Cookie::get('savedItems'), 'cart_item'=>Session::get('cartItems'), 'cart_price'=>(Session::get('cart_price')??0)]);            
            if($member->create($info)===1){
                syncInfo(['user_id'=>( $member->getInfoByName(['id'],$json['account']) )], true);
                echo json_encode(['state'=>true]);
            }else{
                echo json_encode(['state'=>false,'type'=>'fail']);
            }
        }
    }else if($type==='logout'){
        $sp= session_get_cookie_params();
        //清除登入資料、收藏商品資料
        Cookie::set(session_name(),'',time()-60,$sp['path'],$sp['domain'],$sp['secure'],$sp['httponly']);
        Cookie::set('savedItems','', time()-60, path:'/', httponly:true);
        Session::clear();
        echo json_encode(['state'=>true]);
    }else if($type==='check'){
        if(Session::get('state')===true){
            if($_SESSION['timeout']<=time()){
                $sp= session_get_cookie_params();
                Cookie::set(session_name(),'',time()-60,$sp['path'],$sp['domain'],$sp['secure'],$sp['httponly']);
                Session::clear();
            }else{
                // echo 'already login';
            }
        }else{
            // echo 'not logged in'; 
        }
    }
?>  