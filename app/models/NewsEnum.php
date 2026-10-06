<?php
    namespace Models;
    enum newsStatus: string{
        case NotYet= '尚未發布';
        case HomeAndNewsPage= '首頁與專頁顯示';
        case NewsPage= '專頁顯示';
        case TemOff= '臨時下架';
        case Off= '永久下架';
    }
?>