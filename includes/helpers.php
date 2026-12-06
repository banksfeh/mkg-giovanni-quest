<?php
/** Escapa texto para HTML. */
function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/** Caminho de um arquivo em assets/img. */
function img(string $file): string
{
    return 'assets/img/' . $file;
}

/** Converte o nome de um Pokémon no nome do arquivo do sprite. */
function pokemon_slug(string $name): string
{
    $slug = mb_strtolower($name, 'UTF-8');
    $slug = preg_replace('/\(.*?\)/', '', $slug);                 // "(T1H)"
    $slug = preg_replace('/\b(tm|fada|lutador)\b/u', '', $slug);   // "TM", sufixos de tipo
    $slug = str_replace(['’', "'"], '', $slug);                   // Farfetch’d
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

/** URL do sprite, ou null se não existir. */
function sprite_url(string $name, ?string $slug = null): ?string
{
    $slug = $slug ?: pokemon_slug($name);
    return is_file(__DIR__ . '/../assets/img/' . $slug . '.png') ? img($slug . '.png') : null;
}

/** Item "sprite + nome" de um Pokémon. Sem sprite, mostra uma Poké Ball. */
function pokemon_entry(string $name, ?string $slug = null): string
{
    $url  = sprite_url($name, $slug);
    $icon = $url
        ? '<img src="' . e($url) . '" alt="" width="40" height="40" loading="lazy">'
        : '<span class="pokeball" aria-hidden="true"></span>';
    return '<span class="mon">' . $icon . '<span>' . e($name) . '</span></span>';
}

/** Sprite grande, flutuando (usado nos confrontos "VS"). */
function big_sprite(string $name, ?string $slug = null, string $class = ''): string
{
    $url = sprite_url($name, $slug);
    if (!$url) return '<span class="pokeball big ' . e($class) . '" aria-hidden="true"></span>';
    return '<img class="float-sprite ' . e($class) . '" src="' . e($url) . '" alt="' . e($name) . '" loading="lazy">';
}

/** Chip que copia coordenadas para a área de transferência. */
function coords(string $coordinates): string
{
    return '<button type="button" class="coord" data-copy="' . e($coordinates) . '" '
        . 'aria-label="Copiar coordenadas ' . e($coordinates) . '">'
        . '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/></svg>'
        . '<span class="coord-text">' . e($coordinates) . '</span>'
        . '<span class="coord-action">copiar</span></button>';
}

/** Link para um VOD da Twitch num horário específico (formato h:mm:ss). */
function twitch_vod(string $id, string $time): string
{
    [$h, $m, $s] = array_map('intval', explode(':', $time));
    return "https://www.twitch.tv/videos/{$id}?t={$h}h{$m}m{$s}s";
}

/** Card de vídeo do YouTube (abre num modal). */
function video_card(string $youtubeId, string $title, string $description = '', string $tag = 'Vídeo-guia'): string
{
    global $hyoo;
    $thumb = 'https://i.ytimg.com/vi/' . rawurlencode($youtubeId) . '/hqdefault.jpg';
    ob_start(); ?>
    <article class="video glass tilt" data-reveal>
        <button type="button" class="video-cover" data-video="<?= e($youtubeId) ?>" data-title="<?= e($title) ?>" aria-label="Assistir: <?= e($title) ?>">
            <img src="<?= e($thumb) ?>" alt="" loading="lazy">
            <span class="video-scan" aria-hidden="true"></span>
            <span class="video-play" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
        </button>
        <div class="video-body">
            <span class="tag"><?= e($tag) ?></span>
            <h3><?= e($title) ?></h3>
            <?php if ($description): ?><p><?= e($description) ?></p><?php endif; ?>
            <p class="video-credit">Vídeo por <a href="<?= e($hyoo['youtube']) ?>" target="_blank" rel="noreferrer">Hyoo</a> ·
                <a href="https://www.youtube.com/watch?v=<?= e($youtubeId) ?>" target="_blank" rel="noreferrer">abrir no YouTube ↗</a></p>
        </div>
    </article>
    <?php return ob_get_clean();
}

/** Grade de recompensas (ícone + nome + descrição). */
function loot_grid(array $items): string
{
    $html = '<ul class="loot-grid">';
    foreach ($items as $i => $item) {
        $html .= '<li class="loot glass tilt" data-reveal style="--d:' . ($i * 60) . 'ms">'
            . '<span class="loot-icon"><img src="' . e(img($item['icon'])) . '" alt="" loading="lazy"></span>'
            . '<div><strong>' . e($item['name']) . '</strong>';
        if (!empty($item['condition']))   $html .= '<span class="tag">' . e($item['condition']) . '</span>';
        if (!empty($item['description'])) $html .= '<p>' . e($item['description']) . '</p>';
        $html .= '</div></li>';
    }
    return $html . '</ul>';
}

/** Cabeçalho padrão de uma parte da linha do tempo, com botão "concluí". */
function part_head(string $id, string $n, string $title, string $lead): string
{
    ob_start(); ?>
    <div class="part-head" data-reveal>
        <span class="part-node" aria-hidden="true"><?= e($n) ?></span>
        <div>
            <p class="kicker"><?= $n === '★' ? 'Final da quest' : 'Parte ' . e($n) ?></p>
            <h2 id="<?= e($id) ?>-titulo" class="glow-title"><?= e($title) ?></h2>
            <p class="lead"><?= e($lead) ?></p>
        </div>
        <button type="button" class="done-toggle" data-done="<?= e($id) ?>" aria-pressed="false">
            <span class="done-box" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 5 5 9-10"/></svg></span>
            <span class="done-label">Marcar como feita</span>
        </button>
    </div>
    <?php return ob_get_clean();
}
