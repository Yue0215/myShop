<?php
    namespace Service;

    use Core\Database;
    use Http\Session;
    use Http\Cookie;
    use Repository\MemberRepository;
    use Support\Util;
    

    class AuthProcessing{
        private $dblink;
        private $mr;
        public function __construct(Database $db,MemberRepository $mr){
            $this->dblink= $db;
            $this->mr= $mr;
        }
        public static function check(){
            if(Session::get('status')===true){
                //超過登入時效 或 管理者1小時/會員12小時內沒有任何動作即登出
                $now= time();
                if(Session::get('timeout')<=$now || ((Session::get('role')==='member' && $now-Session::get('last_activity')>43200) || (Session::get('role')==='manager' && $now-Session::get('last_activity')>3600))){ 
                    if(Session::get('role')==='manager'){
                        $diff= $now-Session::get('last_activity');
                        $format= floor($diff/3600).' 小時 '.floor(($diff%3600)/60).' 分'.($diff%60).' 秒';
                        Util::record('system_log','目前時間: '.date('Y/m/d H:i:s',$now).'，最後活動時間: '.date('Y/m/d H:i:s',Session::get('last_activity')).'，間隔 '.$format.' ，管理員超過 1 小時未動作，登出帳號');
                    }
                    self::logout();
                    return false;
                }else{
                    //否則更新上次活動時間
                    if(time()-Session::get('last_activity')>60){
                        Session::set('last_activity',time());
                    }
                    return true;
                }
            }else{
                return false;
            }
        }
        public static function getId(){
            return Session::get('user_id');
        }
        // public static function getRole(){
        //     return Session::get('role');
        // }
        public static function isManager(){
            if(Session::get('status')===true && Session::get('role')==='manager'){
                return true;
            }else{
                return false;
            }
        } 
        public static function isMember(){
            if(Session::get('status')===true && Session::get('role')==='member'){
                return true;
            }else{
                return false;
            }
        } 
        //會員登入成功後將資料同步
        private function syncInfo($info){
            //非新註冊帳號需取得資料庫紀錄同步前端
            $savedRecord= (!empty($info['saved_item'])? json_decode($info['saved_item'],true) : []);
            $savedNew= Cookie::get('savedItems')??[];
            $saved= array_unique(array_merge($savedRecord,$savedNew));
            
            $cartRecord= (!empty($info['cart_item'])? json_decode($info['cart_item'],true) : []);
            $cartNew= (!empty(Session::get('cart'))? Session::get('cart') : []);
            // echo "cart record";
            // var_dump($cartNew);
            $cart= $nowCart= [];
            [$cart,$nowCart]= $this->sortCart($cartRecord,$cartNew);
            Cookie::set('savedItems', $saved, time()+60*60*24*30, path:'/', httponly:true);
            Session::set('updateTime', time());
            Session::set('cart', $cart);

            session_regenerate_id(true);
            Session::set('status',true);
            Session::set('role','member');
            Session::set('user_id',$info['id']);
            Session::set('last_activity',time());
            Session::set('timeout', time()+CLIENT_AUTH_LIMIT_TIME);

            //記錄至資料庫
            // $sql= 'UPDATE member SET saved_item=?, cart_item=? WHERE id=?';
            // $params= [json_encode($saved), json_encode($cart), $info['id']];
            // $this->dblink->execute($sql,'ssi',$params);
            $this->mr->updateInfoById($info['id'],['savedItems'=>json_encode($saved),'cart'=>json_encode($cart)]);
            return $nowCart;
        }
        private function sortCart($cart,$newData){ //[ productId=>[optionId=>quantity] ]
            foreach($newData as $pid=>$selectedOptions){
                foreach($selectedOptions as $oid=>$quantity){
                    if(isset($cart[$pid][$oid])){
                        $cart[$pid][$oid]+= $quantity;
                    }else if(isset($cart[$pid])){
                        $cart[$pid][$oid]= $quantity;
                    }else{
                        $cart[$pid]= [$oid=> $quantity];
                    }
                }
            }
            // echo 'after sort=  ';
            // var_dump($cart);
            $nowCart= [];
            foreach($cart as $pid=>$selectedOptions){
                foreach($selectedOptions as $oid=>$info){
                    $nowCart[]= "$pid,$oid";
                }
            }
            return [$cart, $nowCart];
        }


        public function login($account,$password){
            $result= [];
            //管理者
            if($account===MANAGER_ACCOUNT && $password===MANAGER_PASSWORD){
                $result= ['status'=>true, 'role'=>'manager'];
                session_regenerate_id(true);
                Session::set('status',true);
                Session::set('role','manager');
                Session::set('user_id',0);
                Session::set('last_activity',time());
                Session::set('timeout', time()+MANAGER_AUTH_LIMIT_TIME);
            }else if($account===MANAGER_ACCOUNT){
                $result= ['status'=>false,'type'=>'wrongPwd'];
            }else if($password===MANAGER_PASSWORD){
                $result= ['status'=>false,'type'=>'wrongAccount'];
            }else{
                // 會員
                $sql= 'SELECT id,password,status,saved_item,cart_item FROM member WHERE account=?';
                $data= $this->dblink->selectPlural($sql,'s',$account);
                if(count($data)===1){
                    if(password_verify($password,$data[0]['password'])){
                        if($data[0]['status']!=='使用中'){
                            $result= ['status'=>false,'type'=>'suspended'];
                        }else{
                            $nowCart= $this->syncInfo($data[0]);
                            $result= ['status'=>true,'role'=>'member','nowCart'=>json_encode($nowCart)];
                        }
                        
                    }else{
                        $result= ['status'=>false,'type'=>'wrongPwd'];
                    }
                }else if(count($data)<1){
                    $result= ['status'=>false,'type'=>'notExists'];
                }else if(count($data)>1){
                    $result= ['status'=>false,'type'=>'exception'];
                }
            }
            return json_encode($result);
        }


        public function register($account,$data){
            $sql= 'SELECT id FROM member WHERE account=?';
            $records= $this->dblink->selectPlural($sql,'s',$account);
            if(count($records)>0){
                header('Content-Type: application/json');
                return json_encode(['status'=>false,'type'=>'exists']);
            }else{
                $columns= ['account','password', 'phone','mail','birthday'];
                $info= [];
                foreach($columns as $c){
                    if(isset($data[$c])){
                        if($c==='password'){
                            $info[$c]= password_hash($data[$c],PASSWORD_BCRYPT);
                        }else{
                            $info[$c]= $data[$c];
                        }
                    }
                }
                $info['savedItem']= Cookie::get('savedItems');
                $info['cartItem']= json_encode(Session::get('cart')??null);

                // $placeholder= implode(',', array_fill(0,count($info),'?') );
                // $sql= "INSERT INTO member(". implode(',',array_keys($info)) .") VALUES($placeholder)";
                // $result= $this->dblink->execute( $sql, str_repeat('s',count($info)), array_values($info) );
                $result= $this->mr->addNewMember($info);
                if($result){
                    $sql= 'SELECT id FROM member WHERE account=?';
                    $id= $this->dblink->selectOne($sql,'s',$info['account'])['id'];
                    session_regenerate_id(true);
                    Session::set('status',true);
                    Session::set('role','member');
                    Session::set('user_id',$id);
                    Session::set('last_activity',time());
                    Session::set('timeout', time()+CLIENT_AUTH_LIMIT_TIME);
                    header('Content-Type: application/json');
                    return json_encode(['status'=>true]);
                }else{
                    header('Content-Type: application/json');
                    return json_encode(['status'=>false,'type'=>'fail']);
                }
            }
        }
        public static function logout(){
            $sp= session_get_cookie_params();
            Cookie::set(session_name(),'',time()-60,$sp['path'],$sp['domain'],$sp['secure'],$sp['httponly']);
            Cookie::set('savedItems','', time()-60, path:'/', httponly:true);
            Session::clear();
            //更新資料庫紀錄
        }
        
        public static function checkAuth(){
            if(Session::get('status')===true){
                //超過登入時效 或 管理者1小時/會員12小時內沒有任何動作即登出
                if(Session::get('timeout')<=time() || ((Session::get('role')==='member' && time()-Session::get('last_activity')>43200) || (Session::get('role')==='manager' && time()-Session::get('last_activity')>3600))){ 
                    self::logout();
                    return false;
                }else{
                    //否則更新上次活動時間
                    if(time()-Session::get('last_activity')>60){
                        Session::set('last_activity',time());
                    }
                    return true;
                }
            }else{
                return false;
            }
        }
        public static function extendAuth($role,$savedItems=null){
            switch($role){
                case 'member':
                    Session::set('last_activity',time());
                    break;
                case 'visitor':
                    if(Session::get('timeout')-time()<60*60*24*15){
                        $expire= time()+60*60*24*30;
                        Cookie::set(session_name(), session_id(), $expire, '/', true);
                        $savedItems= $savedItems ?? (Cookie::get('savedItems')??[]);
                        Cookie::set('savedItems',$savedItems, $expire, path:'/', httponly:true);
                    }
                    break;
                default:
            }
        }
    }

?>