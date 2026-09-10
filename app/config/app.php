<?php
    
    const BASE_URL= 'http://localhost/myShop';
    const ASSETS_BASE_PATH= BASE_URL.'/public/assets/';

    const MANAGER_ACCOUNT='root';
    const MANAGER_PASSWORD='root123456';
    const MANAGER_AUTH_LIMIT_TIME= 60*60*24; //管理者絕對過期時間(24hr)
    const CLIENT_AUTH_LIMIT_TIME= 60*60*24*3; //會員絕對過期時間(3day)

    // const WEB_PAGE= ['index','news','cart','auth','products','single_product','member','bill_list'];

    const PRODUCT_CLASS= ['全部商品', '烘焙用粉', '烘焙用糖', '乳製品', '巧克力', '其他烘焙原料', '食品添加劑','烘焙工具','烘焙模具','包裝材料'];
    
    const PRODUCTS_SORT_BY= ['timeNto'=>'時間-較新上市','priceLth'=>'價格-從低到高','priceHtl'=>'價格-從高到低'];
    const PAGE_LINK_WINDOW= 1;

    // const PRODUCT_IN_DB= ['id','name','search_words','status','class','shipping_type','origin','manufacturer','description'];
    // const PRODUCT_OPTION_IN_DB= ['id','product_id','option_name','status','size','ingredient','price','stock','launch_time'];
    const MEMBER_INFO= ['ID'=>'id','帳號狀態'=>'status','頭貼'=>'img','帳號'=>'account','密碼'=>'password','生日'=>'birthday','聯絡號碼'=>'phone','信箱'=>'mail','聯絡地址'=>'address','建立時間'=>'createdTime'];
    const PRODUCTS_NUMBER_PER_PAGE= 20;
    const PRODUCTS_NUMBER_PER_OVERVIEW_PAGE= 12;
?>