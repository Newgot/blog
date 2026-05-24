{include file="layouts/header.tpl" title=$post.title}

<article class="mb-5 p-4 bg-white border rounded shadow-sm">
    <h2>{$post.title}</h2>
    <p class="text-muted">
        Опубликовано: {$post.published_at} | Просмотров: {$post.views+1}
    </p>

    {if $categories|@count}
        <p>
            Категории:
            {foreach from=$categories item=cat name=catloop}
                <a href="/category/{$cat.slug}">{$cat.name}</a>{if not $smarty.foreach.catloop.last}, {/if}
            {/foreach}
        </p>
    {/if}

    {if $post.image}
        <img src="{$post.image}" alt="{$post.title}" class="img-fluid mb-3">
    {/if}

    <div>
        {$post.content|nl2br}
    </div>
</article>

<section class="mb-5">
    <h3>Похожие статьи</h3>
    <ul class="list-group">
        {foreach from=$similar item=s}
            <li class="list-group-item">
                <a href="/post/{$s.slug}" class="fw-bold">{$s.title}</a>
                <small class="text-muted">({$s.published_at})</small>
            </li>
        {/foreach}

        {if not $similar|@count}
            <li class="list-group-item">Похожих статей нет.</li>
        {/if}
    </ul>
</section>

{include file="layouts/footer.tpl"}
