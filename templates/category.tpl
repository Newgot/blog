{include file="layouts/header.tpl" title=$category.name}

<h2>{$category.name}</h2>

{if $category.description}
    <p>{$category.description}</p>
{/if}

<div class="mb-3">
    <strong>Сортировать:</strong>
    <a href="?sort=date">по дате</a> |
    <a href="?sort=views">по просмотрам</a>
</div>

<ul class="list-group mb-4">
    {foreach from=$posts item=post}
        <li class="list-group-item">
            <a href="/post/{$post.slug}" class="fw-bold">{$post.title}</a>
            <small class="text-muted">({$post.published_at})</small>
            <p class="mb-0">{$post.description}</p>
        </li>
    {/foreach}
</ul>

{if $pages > 1}
    <nav>
        <ul class="pagination">
            {section name=p start=1 loop=$pages+1}
                {if $smarty.section.p.index == $page}
                    <li class="page-item active">
                        <span class="page-link">{$smarty.section.p.index}</span>
                    </li>
                {else}
                    <li class="page-item">
                        <a class="page-link" href="?page={$smarty.section.p.index}&sort={$sort}">
                            {$smarty.section.p.index}
                        </a>
                    </li>
                {/if}
            {/section}
        </ul>
    </nav>
{/if}

{include file="layouts/footer.tpl"}
