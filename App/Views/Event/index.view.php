<h1>Zoznam udalostí</h1>
<?php if ($user->isLoggedIn()) { ?>
    <a href="<?= $link->url('event.create') ?>">Pridať udalosť</a>
<?php } ?>
<a href="<?= $link->url('game.index') ?>">Hry</a>

<div id="event-filter">
    <div class="filter-bar">
        <input type="search" id="filter-search" placeholder="Hľadať podľa názvu..." aria-label="Hľadať">
        <select id="filter-type" aria-label="Typ udalosti">
            <option value="">Všetky typy</option>
            <option>LAN party</option>
            <option>Stolové hry</option>
            <option>Online</option>
        </select>
        <select id="filter-game" aria-label="Hra">
            <option value="">Všetky hry</option>
        </select>
        <select id="filter-sort" aria-label="Zoradenie">
            <option value="date-asc">Dátum: najbližšie</option>
            <option value="date-desc">Dátum: najvzdialenejšie</option>
            <option value="title-asc">Názov: A–Z</option>
            <option value="title-desc">Názov: Z–A</option>
        </select>
        <button type="button" id="filter-reset">Zrušiť filtre</button>
    </div>

    <p id="filter-count"></p>
    <p id="filter-empty" hidden>Žiadne udalosti nevyhovujú filtrom.</p>

    <div class="event-list">
        <?php foreach ($events as $event) { ?>
            <?php
            $game = null;
            if ($event->getGameId() !== null) {
                $game = \App\Models\Game::getOne($event->getGameId());
            }
            $gameName = $game !== null ? $game->getName() : 'bez hry';
            ?>
            <article class="event-item"
                data-title="<?= htmlspecialchars($event->getTitle()) ?>"
                data-type="<?= htmlspecialchars($event->getType()) ?>"
                data-game="<?= htmlspecialchars($gameName) ?>"
                data-date="<?= htmlspecialchars($event->getEventDate()) ?>">
                <p>
                    <?= htmlspecialchars($event->getTitle()) ?> (<?= htmlspecialchars($event->getType()) ?>),
                    <?= $event->getEventDate() ?>, <?= htmlspecialchars($event->getLocation()) ?>,
                    <?= htmlspecialchars($gameName) ?>
                    <?php if ($user->isLoggedIn() && $user->getRole() === 'admin') { ?>
                        <a href="<?= $link->url('event.delete', ['id' => $event->getId()]) ?>">Zmazať</a>
                        <a href="<?= $link->url('event.edit', ['id' => $event->getId()]) ?>">Upraviť</a>
                    <?php } ?>
                </p>
            </article>
        <?php } ?>
    </div>
</div>

<script src="<?= $link->asset('js/event-filter.js') ?>"></script>