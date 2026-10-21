<?php
    namespace Models;
    enum ProductStatus: string{
        case NOT_YET= '尚未上架';
        case ON= '上架中';
        case TEM_OFF= '臨時下架';
        case OFF= '永久下架';
    }
    enum Category: string{
        case POWDERS= '烘焙用粉';
        case SUGAR= '烘焙用糖';
        case DAIRY= '乳製品';
        case CHOCOLATE= '巧克力';
        case ADDITIVES= '食品添加劑';
        case TOOLS= '烘焙工具';
        case MOLDS= '烘焙模具';
        case PACKAGINGS= '包裝材料';
        case OTHERS= '其他烘焙原料';
    }
    enum ShippingType: string{
        case NORMAL= '一般配送(常溫配送)';
        case REFRIGERATION= '冷藏配送';
        case FREEZING= '冷凍配送';
    }
?>