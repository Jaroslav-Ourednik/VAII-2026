<h1>Registrácia</h1>

<?php foreach ($errors as $error) { ?>
    <p><?= e($error) ?></p>
<?php } ?>

<form method="post" action="<?= $link->url('auth.register') ?>">
    <p>
        <label for="login">Login</label><br>
        <input type="text" id="login" name="login" value="<?= e($login) ?>" required>
    </p>
    <p>
        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
    </p>
    <p>
        <label for="password">Heslo (min. 8 znakov)</label><br>
        <input type="password" id="password" name="password" required>
    </p>
    <p>
        <label for="password2">Heslo znova</label><br>
        <input type="password" id="password2" name="password2" required>
    </p>
    <button type="submit" name="submit">Registrovať sa</button>
</form>