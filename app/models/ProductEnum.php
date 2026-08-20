<?php
    namespace Models;
    enum productStatus: string{
        case NotYet= '尚未上架';
        case On= '上架中';
        case TemOff= '臨時下架';
        case Off= '永久下架';
    }
    enum Category: string{
        case Powders= '烘焙用粉';
        case Sugar= '烘焙用糖';
        case Dairy= '乳製品';
        case Chocolate= '巧克力';
        case Additives= '食品添加劑';
        case Tools= '烘焙工具';
        case Molds= '烘焙模具';
        case Packagings= '包裝材料';
        case Others= '其他烘焙原料';
    }
    enum ShippingType: string{
        case Normal= '一般配送(常溫配送)';
        case Refrigeration= '冷藏配送';
        case Freezing= '冷凍配送';
    }
?>