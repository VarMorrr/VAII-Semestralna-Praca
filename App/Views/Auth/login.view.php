<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-head">
    <h1>Log in</h1>
</div>

<form class="entity-form" method="post" action="<?= $link->url('auth.login') ?>">
    <?php if ($message !== null) { ?>
        <p class="form-error" role="alert"><?= e($message) ?></p>
    <?php } ?>
    <div class="field">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" required autofocus>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
    </div>
    <div class="form-actions">
        <button class="btn" type="submit">Log in</button>
        <a class="btn btn-outline" href="<?= $link->url('auth.register') ?>">Sign up</a>
    </div>
</form>
