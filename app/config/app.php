<?php
    
    const BASE_URL= 'http://localhost/myShop';
    const ASSETS_BASE_PATH= BASE_URL.'/public/assets/';
    const WEB_NEED_AUTH_PAGE= ['member','bill_list'];
    const WEB_PAGE= ['index','news','cart','auth','products','single_product'];
    const ITEM_CLASS= ['全部商品', '烘焙用粉', '烘焙用糖', '乳製品', '巧克力', '其他烘焙原料', '食品添加劑','烘焙工具','烘焙模具','包裝材料'];
    const ROOT_ACCOUNT='root';
    const ROOT_PASSWORD='root123456';
    const MANAGER_AUTH_LIMIT_TIME= 60*60*24; //管理者絕對過期時間(24hr)
    const CLIENT_AUTH_LIMIT_TIME= 60*60*24*3; //會員絕對過期時間(3day)
?>