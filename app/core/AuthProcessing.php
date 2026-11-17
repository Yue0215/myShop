<?php
    // namespace Core;
    
    // use Http\Session;
    // use Http\Cookie;

    // class AuthProcessing{
    //     public static function logout(){
    //         $sp= session_get_cookie_params();
    //         Cookie::set(session_name(),'',time()-60,$sp['path'],$sp['domain'],$sp['secure'],$sp['httponly']);
    //         Cookie::set('savedItems','', time()-60, path:'/', httponly:true);
    //         Session::clear();
    //     }
    //     public static function checkAuth(){
    //         if(Session::get('status')===true){
    //             //超過登入時效 或 管理者1小時/會員12小時內沒有任何動作即登出
    //             if(Session::get('timeout')<=time() || ((Session::get('role')==='member' && time()-Session::get('last_activity')>43200) || (Session::get('role')==='manager' && time()-Session::get('last_activity')>3600))){ 
    //                 self::logout();
    //                 return false;
    //             }else{
    //                 //否則更新上次活動時間
    //                 if(time()-Session::get('last_activity')>60){
    //                     Session::set('last_activity',time());
    //                 }
    //                 return true;
    //             }
    //         }else{
    //             return false;
    //         }
    //     }
    //     public static function extendAuth($role,$savedItems=null){
    //         switch($role){
    //             case 'member':
    //                 Session::set('last_activity',time());
    //                 break;
    //             case 'visitor':
    //                 if(Session::get('timeout')-time()<60*60*24*15){
    //                     $expire= time()+60*60*24*30;
    //                     Cookie::set(session_name(), session_id(), $expire, '/', true);
    //                     $savedItems= $savedItems ?? (Cookie::get('savedItems')??[]);
    //                     Cookie::set('savedItems',$savedItems, $expire, path:'/', httponly:true);
    //                 }
    //                 break;
    //             default:
    //         }
    //     }
    // }
?>