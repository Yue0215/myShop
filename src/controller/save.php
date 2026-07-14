<?php
    header('Content-Type: application/json');
    
    use Src\Core\Database;
    use Src\Http\Cookie;
    use Src\Http\Session;
    use Src\Model\Member;
    use Src\Controller\Auth;
    

    $json= json_decode(file_get_contents('php://input'),true);

    $savedItems= ((Cookie::get('savedItems')==null)? [] : Cookie::get('savedItems'));
    $timeout= Session::get('timeout');
    if(!empty($json['savedItem']) && ctype_digit($json['savedItem'])){
        $savedNew= json_decode($json['savedItem']);
        switch($json['type']){
            case 'push':
                $savedItems[]= $savedNew;
                Cookie::set('savedItems',$savedItems, $timeout, path:'/', httponly:true);
                break;
            case 'remove':
                $index= array_search($savedNew,$savedItems);
                if($index!==false){
                    array_splice($savedItems,$index,1);
                    Cookie::set('savedItems',$savedItems, $timeout, path:'/', httponly:true);
                }
                break;
            default:
        }
        if(Session::get('state')===true && Session::get('role')==='member'){
            $member->updateInfoById(Session::get('user_id'),['saved_item'=>json_encode($savedItems)]);
            Auth::extendAuth('member');
        }else if(Session::get('state')===false || Session::get('state')===null){
            Auth::extendAuth('visitor',$savedItems);
        }
        echo json_encode(['state'=>true]);
    }else{
        echo json_encode(['state'=>false]);
    }
?>