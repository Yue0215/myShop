<?php
    namespace Models;
    enum NewsStatus: string{
        case NOT_YET= '尚未發布';
        case HOME_AND_NEWS_PAGE= '首頁與專頁顯示';
        case NEWS_PAGE= '專頁顯示';
        case TEM_OFF= '臨時下架';
        case OFF= '永久下架';
    }
?>