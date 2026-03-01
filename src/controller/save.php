<?php
    header('Content-Type: application/json');
    
    use Src\Core\Database;
    use Src\Http\Cookie;
    use Src\Http\Session;
    use Src\Model\Member;
    
    $json= json_decode(file_get_contents('php://input'),true);

    $savedItems= ((Cookie::get('savedItems')==null)? [] : Cookie::get('savedItems'));
    if(!empty($json['savedItem']) && ctype_digit($json['savedItem'])){
        $savedNew= json_decode($json['savedItem']);
        switch($json['type']){
            case 'push':
                $savedItems[]= $savedNew;
                Cookie::set('savedItems',$savedItems, time()+60*60*24*30, path:'/', httponly:true);
                break;
            case 'remove':
                $index= array_search($savedNew,$savedItems);
                if($index!==false){
                    array_splice($savedItems,$index,1);
                    Cookie::set('savedItems',$savedItems, time()+60*60*24*30, path:'/', httponly:true);
                }
                break;
            default:
        }
        if(Session::get('state')===true && Session::get('role')=== 'member'){
            $member= new Member(new Database());
            return $member->updateInfoById($user,['save_item'=>$savedItems]);
        }
        echo json_encode(['state'=>true]);
    }
?>