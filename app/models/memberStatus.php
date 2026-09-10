<?php
    namespace Models;
    enum memberStatus: string{
        case active= '使用中';
        case suspended= '已停權';
        case deleted= '已註銷';
    }
?>