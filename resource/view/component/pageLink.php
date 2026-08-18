<nav class="mt-5 mb-3 w-100" aria-label="Page navigation">
    <ul class="pagination pagination-md justify-content-center">
    <?php
    //頁籤
        foreach($pageLink as $p){
            switch($p['type']){
                case 'page':
                    $isActive= ($p['active']?' active':'');
                    $isAble= ($p['active']?' disabled':'');
                    echo "<li class='page-item$isActive'>
                            <button type='button' class='page-link' data-action='pageChange' data-goal={$p['value']}$isAble>{$p['value']}</button>
                            </li>";
                    break;
                case 'control':
                    $goal= (isset($p['value'])?"data-goal='{$p['value']}'":'');
                    echo "<li class='page-item'>
                            <button type='button' class='page-link' data-action='pageChange' $goal aria-label='{$p['action']}'>
                            <span aria-hidden='true'>{$p['view']}</span>
                            </button>
                        </li>";
                    break;
                case 'show':
                    echo "<li class='page-item'>
                            <button type='button' class='page-link disabled' aria-label='morePages'>
                            <span aria-hidden='true'>{$p['view']}</span>
                            </button>
                        </li>";
                    break;
                default:
            }        
        }
    ?>
    </ul>
</nav>