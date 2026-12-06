<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Monster[] $monsters */
/** @var \Framework\Auth\AppUser $user */

$canEdit = $user->isLoggedIn();
$canDelete = $canEdit && $user->isAdmin();
?>
<p class="breadcrumb"><a href="<?= $link->url('monster.index') ?>">My worlds</a> / Elmoria</p>

<div class="page-head">
    <h1>Elmoria &middot; monsters</h1>
    <?php if ($canEdit) { ?>
        <a class="btn" href="<?= $link->url('monster.add') ?>">+ Add monster</a>
    <?php } ?>
</div>

<div class="toolbar">
    <div class="field">
        <label for="monster-search">Search</label>
        <input id="monster-search" type="search" placeholder="Monster name">
    </div>
    <div class="field">
        <label for="monster-biome">Biome</label>
        <select id="monster-biome">
            <option value="">All biomes</option>
        </select>
    </div>
    <div class="field">
        <label for="monster-danger">Danger</label>
        <select id="monster-danger">
            <option value="">Any danger</option>
            <option value="low">Low (1-3)</option>
            <option value="mid">Medium (4-6)</option>
            <option value="high">Deadly (7-10)</option>
        </select>
    </div>
    <div class="field">
        <label for="monster-sort">Sort by</label>
        <select id="monster-sort">
            <option value="id:asc">Default order</option>
            <option value="name:asc">Name A-Z</option>
            <option value="name:desc">Name Z-A</option>
            <option value="danger:asc">Danger low to high</option>
            <option value="danger:desc">Danger high to low</option>
            <option value="hp:asc">HP low to high</option>
            <option value="hp:desc">HP high to low</option>
        </select>
    </div>
    <button class="btn btn-outline" type="button" id="monster-reset">Reset</button>
    <p class="result-count" id="monster-count">Found: <?= count($monsters) ?></p>
</div>

<section aria-label="Monster list">
    <?php if (count($monsters) === 0) { ?>
        <p>There are no monsters yet.</p>
    <?php } else { ?>
        <table id="monster-table">
            <thead>
                <tr><th data-sort="name">Name</th><th data-sort="biome">Biome</th><th data-sort="danger">Danger</th><th data-sort="hp">HP</th><?php if ($canEdit) { ?><th>Actions</th><?php } ?></tr>
            </thead>
            <tbody>
                <?php foreach ($monsters as $monster) { ?>
                    <?php $dangerClass = $monster->danger >= 7 ? 'danger-high' : ($monster->danger >= 4 ? 'danger-mid' : 'danger-low'); ?>
                    <?php $biome = $monster->getBiome(); ?>
                    <?php $biomeName = $biome !== null ? $biome->name : '-'; ?>
                    <tr data-id="<?= (int)$monster->id ?>" data-name="<?= e($monster->name) ?>" data-biome="<?= e($biomeName) ?>" data-danger="<?= (int)$monster->danger ?>" data-hp="<?= (int)$monster->hp ?>">
                        <td data-label="Name"><?= e($monster->name) ?></td>
                        <td data-label="Biome"><?= e($biomeName) ?></td>
                        <td data-label="Danger" class="<?= $dangerClass ?>"><?= (int)$monster->danger ?> / 10</td>
                        <td data-label="HP"><?= (int)$monster->hp ?></td>
                        <?php if ($canEdit) { ?>
                        <td data-label="Actions">
                            <div class="actions">
                                <a class="btn btn-outline btn-small" href="<?= $link->url('monster.edit', ['id' => $monster->id]) ?>">Edit</a>
                                <?php if ($canDelete) { ?>
                                    <form method="post" action="<?= $link->url('monster.delete') ?>" data-confirm="Delete this monster?">
                                        <input type="hidden" name="id" value="<?= (int)$monster->id ?>">
                                        <button class="btn btn-danger btn-small" type="submit">Delete</button>
                                    </form>
                                <?php } ?>
                            </div>
                        </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</section>

<script src="<?= $link->asset('js/terra-nova.js') ?>" defer></script>
