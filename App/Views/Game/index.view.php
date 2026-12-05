<h1>Zoznam hier</h1>

<?php if ($user->isLoggedIn() && $user->getRole() === 'admin') { ?>
    <p><a href="<?= $link->url('game.create') ?>">Pridať hru</a></p>
<?php } ?>

<?php foreach ($games as $game) { ?>
    <p>
        <?= htmlspecialchars($game->getName()) ?> (<?= htmlspecialchars($game->getPlatform()) ?>),
        max. <?= $game->getMaxPlayers() ?> hráčov
        <?php if ($user->isLoggedIn() && $user->getRole() === 'admin') { ?>
            <a href="<?= $link->url('game.edit', ['id' => $game->getId()]) ?>">Upraviť</a>
            <a href="<?= $link->url('game.delete', ['id' => $game->getId()]) ?>">Zmazať</a>
        <?php } ?>
    </p>
<?php } ?>