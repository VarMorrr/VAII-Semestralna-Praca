<?php

/** @var string[] $errors */
/** @var string $username */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-head">
    <h1>Sign up</h1>
</div>

<form class="entity-form" method="post" action="<?= $link->url('auth.register') ?>">
    <?php if (count($errors) > 0) { ?>
        <ul class="form-error" role="alert">
            <?php foreach ($errors as $error) { ?>
                <li><?= e($error) ?></li>
            <?php } ?>
        </ul>
    <?php } ?>
    <div class="field">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" minlength="3" maxlength="50" required autofocus value="<?= e($username) ?>">
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" minlength="6" required>
    </div>
    <div class="field">
        <label for="passwordConfirm">Repeat password</label>
        <input id="passwordConfirm" name="passwordConfirm" type="password" minlength="6" required>
    </div>
    <div class="form-actions">
        <button class="btn" type="submit">Create account</button>
        <a class="btn btn-outline" href="<?= $link->url('auth.login') ?>">Log in</a>
    </div>
</form>
