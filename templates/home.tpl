{include file="layouts/header.tpl" title="Главная"}

<h2 class="mb-4">Категории</h2>

{foreach from=$categories item=category}
    <section class="mb-5 p-3 border rounded bg-white shadow-sm">
        <h3>
            <a href="/category/{$category.slug}" class="text-decoration-none">
                {$category.name}
            </a>
        </h3>

        {if $category.description}
            <p>{$category.description}</p>
        {/if}

        <ul class="list-group mb-3">
            {foreach from=$category.posts item=post}
                <li class="list-group-item">
                    <a href="/post/{$post.slug}" class="fw-bold">{$post.title}</a>
                    <small class="text-muted">({$post.published_at})</small>
                    <p class="mb-0">{$post.description}</p>
                </li>
            {/foreach}
        </ul>

        <p>
            <a href="/category/{$category.slug}" class="btn btn-outline-primary btn-sm">
                Все статьи
            </a>
        </p>
    </section>
{/foreach}

{include file="layouts/footer.tpl"}
