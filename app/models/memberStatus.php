<?php
    namespace Models;
    enum MemberStatus: string{
        case ACTIVE= '使用中';
        case SUSPENDED= '已停權';
        case DELETED= '已註銷';
    }
?>