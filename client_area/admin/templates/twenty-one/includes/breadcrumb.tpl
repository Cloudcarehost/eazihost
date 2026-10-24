<ol class="breadcrumb">
    {if $breadcrumb|@count == 1}
        {foreach $breadcrumb as $item}
            {if $item.label != $LANG.globalsystemname}
                <li class="breadcrumb-item">
                    <a href="index.php"><i class="fas fa-home cch-crumb-home" aria-hidden="true"></i>{$LANG.globalsystemname}</a>
                </li>
            {/if}
        {/foreach}
    {/if}
    {foreach $breadcrumb as $item}
        <li class="breadcrumb-item{if $item@last} active{/if}"{if $item@last} aria-current="page"{/if}>
            {if !$item@last}<a href="{$item.link}">{/if}
            {if $item@first && !$item@last}<i class="fas fa-home cch-crumb-home" aria-hidden="true"></i>{/if}
            {$item.label}
            {if !$item@last}</a>{/if}
        </li>
    {/foreach}
</ol>
