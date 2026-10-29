<?php
    
    const BASE_URL= 'http://localhost/myShop';
    const ASSETS_BASE_PATH= BASE_URL.'/public/assets/';
    
    //圖片路徑設定
    const MEMBER_IMG_PATH= ASSETS_BASE_PATH.'img/member/';
    const SAVE_MEMBER_IMG_PATH= 'C:/xampp/htdocs/myShop/public/assets/img/member/';
    const PRODUCT_IMG_PATH= ASSETS_BASE_PATH.'img/all_items/';
    const NEWS_IMG_PATH= ASSETS_BASE_PATH.'img/news/';
    const SAVE_NEWS_IMG_PATH= 'C:/xampp/htdocs/myShop/public/assets/img/news/';


    //權限相關設定
    const MANAGER_ACCOUNT='root';
    const MANAGER_PASSWORD='root123456';
    const MANAGER_AUTH_LIMIT_TIME= 60*60*24; //管理者絕對過期時間(24hr)
    const CLIENT_AUTH_LIMIT_TIME= 60*60*24*3; //會員絕對過期時間(3day)


    //商品相關設定
    const PRODUCT_CLASS= ['全部商品', '烘焙用粉', '烘焙用糖', '乳製品', '巧克力', '其他烘焙原料', '食品添加劑','烘焙工具','烘焙模具','包裝材料'];
    const PRODUCTS_SORT_BY= ['timeNto'=>'時間-較新上市','timeOtn'=>'時間-較早上市','priceLth'=>'價格-從低到高','priceHtl'=>'價格-從高到低'];
    const PAGE_LINK_WINDOW= 1;
    const PRODUCTS_NUMBER_PER_PAGE= 20;
    const PRODUCTS_NUMBER_PER_OVERVIEW_PAGE= 12;

    // const PRODUCT_IN_DB= ['id','name','search_words','status','class','shipping_type','origin','manufacturer','description'];
    // const PRODUCT_OPTION_IN_DB= ['id','product_id','option_name','status','size','ingredient','price','stock','launch_time'];


    //管理者相關設定
    const MEMBER_INFO= ['ID'=>'id','帳號'=>'account','帳號狀態'=>'status','頭貼'=>'img','密碼'=>'password','生日'=>'birthday','聯絡號碼'=>'phone','信箱'=>'mail','聯絡地址'=>'address','註冊時間'=>'createdTime','備註'=>'managerNote'];
    // const MEMBER_INFO= ['ID'=>'id','帳號狀態'=>'status','頭貼'=>'img','帳號'=>'account','生日'=>'birthday','聯絡號碼'=>'phone','信箱'=>'mail','聯絡地址'=>'address','建立時間'=>'createdTime','備註'=>'managerNote'];
    const PRODUCT_INFO= ['ID'=>'id','名稱'=>'name','商品狀態'=>'status','商品照'=>'imgs','搜尋關鍵字'=>'searchWords','商品分類'=>'category','規格'=>'productOptions','寄送方式'=>'shippingType','產地'=>'origin','商品說明'=>'description','建立時間'=>'createdTime','更新時間'=>'updatedTime'];
    const PRODUCT_OPTION_INFO= ['規格名稱'=>'optionName','規格狀態'=>'optionStatus','規格照片'=>'optionImgs','尺寸'=>'optionSize','成分'=>'optionIngredient','價格'=>'optionPrice','庫存數量'=>'optionStock','上架時間'=>'optionLaunchedTime','下架時間'=>'optionRemovedTime','建立時間'=>'optionCreatedTime','更新時間'=>'optionUpdatedTime'];
    const NEWS_INFO= ['ID'=>'id','標題'=>'title','狀態'=>'status','照片'=>'img','標籤'=>'hashtag','內容'=>'content','發布時間'=>'launchedTime','下架時間'=>'removedTime','建立時間'=>'createdTime','更新時間'=>'updatedTime'];
    //會員相關設定


    //預設顯示內容
    // const DEFAULT_PRODUCT_IMG= ASSETS_BASE_PATH.'img/defaults/productImg.jpg';
    const DEFAULT_MEMBER_IMG= ASSETS_BASE_PATH.'img/defaults/memberImg.jpg';
    const NOIMG_IMG_PATH= ASSETS_BASE_PATH.'img/defaults/no_img.jpg';
?>