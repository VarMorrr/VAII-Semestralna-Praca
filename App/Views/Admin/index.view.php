<?php

/** @var \App\Models\User[] $users */
?>
<div class="page-head">
    <h1>Users</h1>
</div>

<p class="result-count">Found: <?= count($users) ?></p>

<section aria-label="User list">
    <table>
        <thead>
            <tr><th>ID</th><th>Username</th><th>Role</th></tr>
        </thead>
        <tbody>
            <?php foreach ($users as $account) { ?>
                <tr>
                    <td data-label="ID"><?= (int)$account->id ?></td>
                    <td data-label="Username"><?= e($account->username) ?></td>
                    <td data-label="Role"><?= e($account->role) ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</section>
