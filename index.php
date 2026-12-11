<?php
require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/includes/data.php';
$v = function (string $file) { return $file . '?v=' . filemtime(__DIR__ . '/' . $file); };
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07060d">
    <meta name="description" content="<?= e($site['description']) ?>">
    <title><?= e($site['title']) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= img('mkg-logo.svg') ?>">
    <link rel="stylesheet" href="<?= $v('assets/css/style.css') ?>">
</head>
<body>
<a class="skip-link" href="#parte-1">Pular para o guia</a>
<div class="cursor-glow" aria-hidden="true"></div>

<!-- ================= TOPO ================= -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="#inicio" aria-label="MKG — início">
            <img src="<?= img('mkg-logo.svg') ?>" alt="" width="34" height="34">
            <span class="brand-name">MKG</span><span class="brand-sub">guia do clã</span>
        </a>
        <nav class="topnav" aria-label="Partes da quest">
            <?php foreach ($parts as $p): ?>
                <a href="#<?= e($p['id']) ?>" data-nav="<?= e($p['id']) ?>"><span><?= e($p['n']) ?></span><?= e($p['label']) ?></a>
            <?php endforeach; ?>
        </nav>
        <button type="button" class="progress-btn" data-drawer-open aria-controls="drawer">
            <svg class="ring" viewBox="0 0 36 36" aria-hidden="true"><circle cx="18" cy="18" r="15"/><circle class="ring-fill" cx="18" cy="18" r="15"/></svg>
            <span class="progress-count">0/<?= count($parts) ?></span>
            <span class="progress-text">Meu progresso</span>
        </button>
    </div>
    <div class="scroll-bar" aria-hidden="true"><span></span></div>
</header>

<!-- ================= HERO ================= -->
<section class="hero" id="inicio">
    <canvas class="hero-particles" aria-hidden="true"></canvas>
    <div class="hero-grid" aria-hidden="true"></div>
    <div class="hero-inner">
        <div class="hero-copy">
            <p class="badge"><span class="dot"></span> Clã MKG apresenta</p>
            <h1>
                <span class="h1-small">Giovanni’s</span>
                <span class="glitch" data-text="RETURN QUEST">RETURN QUEST</span>
            </h1>
            <p class="hero-typed">O chefe voltou. <span class="typed" data-words='["Bora derrubar a Rocket.","Dez NPCs. Quatro dungeons. Zero desculpas.","Do Mt. Silver ao Mewtwo, passo a passo.","Feito pela MKG, pra galera toda."]'></span><span class="caret">|</span></p>
            <div class="hero-actions">
                <a class="btn btn-primary magnetic" href="#parte-1">Partiu, Parte 01
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                <button type="button" class="btn btn-ghost magnetic" data-video="<?= e($site['trailer']) ?>" data-title="Trailer da quest">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> Ver o trailer</button>
            </div>
        </div>
        <div class="hero-orbit" aria-hidden="true">
            <div class="orbit-core"><img src="<?= img('mkg-logo.svg') ?>" alt=""></div>
            <div class="orbit orbit-1"><img src="<?= img('mewtwo.png') ?>" alt=""></div>
            <div class="orbit orbit-2"><img src="<?= img('celebi.png') ?>" alt=""></div>
            <div class="orbit orbit-3"><img src="<?= img('mew.png') ?>" alt=""></div>
            <div class="orbit orbit-4"><img src="<?= img('persian.png') ?>" alt=""></div>
            <span class="ring-deco r1"></span><span class="ring-deco r2"></span>
        </div>
    </div>
    <a class="scroll-hint" href="#parte-1" aria-label="Rolar para o guia"><span></span></a>
</section>

<main class="timeline">

<!-- ================= PARTE 1 ================= -->
<section class="part" id="parte-1" aria-labelledby="parte-1-titulo">
    <?= part_head('parte-1', '01', 'Caça aos 10 NPCs', 'Terminou The Time Traveler Quest? Então cola no Looker, na delegacia de Goldenrod. A missão é vencer os dez NPCs dos clãs e juntar as 30 Strange Balls.') ?>

    <ul class="stat-row" data-reveal>
        <li class="glass"><strong data-count="10">0</strong><span>batalhas 3×3</span></li>
        <li class="glass"><strong data-count="3">0</strong><span>Strange Balls por vitória</span></li>
        <li class="glass"><strong data-count="30">0</strong><span>Strange Balls pra avançar</span></li>
    </ul>

    <?= video_card($videos['npcs'], 'Onde fica cada NPC', 'O caminho até os dez NPCs da quest.') ?>

    <h3 class="block-title" data-reveal>Escolha o clã</h3>
    <p class="block-sub" data-reveal>Clique num clã pra ver coordenadas, rota, o time do NPC e os pokes que a gente usa contra cada um. Use o ✓ no canto pra marcar os que você já fez.</p>
    <p class="clan-progress" data-reveal><span class="clan-progress-bar" aria-hidden="true"><span data-tick-bar="clans"></span></span><strong class="clan-count" data-tick-count="clans">0/<?= count($clans) ?></strong> clãs feitos</p>
    <div class="clan-grid" role="tablist" aria-label="Clãs">
        <?php foreach ($clans as $i => $clan): $id = strtolower($clan['name']); ?>
            <div class="clan-cell" role="presentation" data-tick-cell="clans:<?= $id ?>" style="--c: <?= e($clan['color']) ?>; --d: <?= $i * 40 ?>ms" data-reveal>
                <button type="button" role="tab" class="clan-card tilt" id="tab-<?= $id ?>" aria-controls="npc-<?= $id ?>"
                        aria-selected="<?= $i === 0 ? 'true' : 'false' ?>">
                    <img src="<?= img($id . '.png') ?>" alt="" width="40" height="40">
                    <span><?= e($clan['name']) ?></span>
                </button>
                <button type="button" class="clan-tick" data-tick="clans:<?= $id ?>" aria-pressed="false" aria-label="Marcar <?= e($clan['name']) ?> como feito" title="Marcar como feito">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                </button>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="npc-stage">
        <?php foreach ($clans as $i => $clan): $id = strtolower($clan['name']); ?>
        <article class="npc glass" id="npc-<?= $id ?>" role="tabpanel" aria-labelledby="tab-<?= $id ?>" style="--c: <?= e($clan['color']) ?>" <?= $i === 0 ? '' : 'hidden' ?>>
            <div class="npc-side">
                <img class="npc-emblem" src="<?= img($id . '.png') ?>" alt="">
                <p class="kicker">NPC do clã</p>
                <h3><?= e($clan['name']) ?></h3>
                <ol class="route">
                    <?php foreach ($clan['route'] as $k => [$c, $instruction]): ?>
                        <li><span class="route-step"><?= $k + 1 ?></span><div><?= coords($c) ?><?php if ($instruction): ?><p><?= e($instruction) ?></p><?php endif; ?></div></li>
                    <?php endforeach; ?>
                </ol>
                <?php if (!empty($clan['screenshot'])): ?>
                    <a class="link" href="<?= e($clan['screenshot']) ?>" target="_blank" rel="noreferrer">Ver print da rota ↗</a>
                <?php endif; ?>
                <button type="button" class="clan-done-btn" data-tick="clans:<?= $id ?>" aria-pressed="false">
                    <span class="clan-done-box" aria-hidden="true"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg></span>
                    <span class="clan-done-label">Marcar como feito</span>
                </button>
            </div>
            <div class="npc-fight">
                <p class="npc-fight-head"><span>Poke do NPC</span><span>Quem a MKG manda</span></p>
                <ul class="npc-team">
                    <?php foreach ($clan['team'] as $k => [$name, $type, $slug, $ours]): ?>
                        <li style="--d: <?= $k * 90 ?>ms">
                            <div class="npc-foe">
                                <?= big_sprite($name, $slug) ?>
                                <strong><?= e($name) ?></strong>
                                <span class="type-chip"><?= e($type) ?></span>
                            </div>
                            <span class="vs-badge">VS</span>
                            <div class="npc-ours">
                                <?= big_sprite($ours[0], $ours[1], 'sm') ?>
                                <strong><?= e($ours[0]) ?></strong>
                                <?php if ($ours[2]): ?><span class="device-tag" title="Use o Device neste Pokémon">Device</span><?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <h3 class="block-title" data-reveal>Quanto você leva</h3>
    <div class="tiers">
        <?php foreach ($part1Rewards as $i => $r): ?>
            <article class="tier glass tilt tier-<?= strtolower($r['name']) ?>" data-reveal style="--d: <?= $i * 90 ?>ms">
                <p class="kicker"><?= e($r['name']) ?></p>
                <p class="tier-value"><strong data-count="<?= $r['coins'] * 10 ?>">0</strong> coins</p>
                <p><?= $r['coins'] ?> <?= $r['coins'] === 1 ? 'coin' : 'coins' ?> + 1KK de XP por vitória</p>
                <p class="muted">10KK de XP no total</p>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="callout glass" data-reveal>
        <div class="callout-icon" aria-hidden="true"><?= big_sprite('Onix') ?></div>
        <div>
            <h3>Próximo passo: achar o Silver</h3>
            <ol class="steps">
                <li>Com as 30 Strange Balls, volte à delegacia de Goldenrod.</li>
                <li>Depois das cenas, vá até o Mt. Silver.</li>
                <li>Fale com o Silver do lado de fora do Mt. Silver pra liberar a Parte 02.</li>
            </ol>
        </div>
    </div>
</section>

<!-- ================= PARTE 2 ================= -->
<section class="part" id="parte-2" aria-labelledby="parte-2-titulo">
    <?= part_head('parte-2', '02', 'As 4 dungeons do Mt. Silver', 'O Silver te espera na entrada do Mt. Silver. Fecha as quatro dungeons abaixo e depois encontra ele na Meteor Cave.') ?>

    <div class="tips glass" data-reveal>
        <h3><span class="tips-icon">!</span> Antes de entrar</h3>
        <ul>
            <li>Leve um Pokémon tanque pra puxar os inimigos e se posicionar.</li>
            <li>Dá pra entrar pelo Mt. Silver 150+ ou 250+. As coordenadas aqui são do 150+.</li>
            <li>Dentro das dungeons, todo mundo tem a mesma velocidade.</li>
            <li>Tem checkpoint quando você chega no duelo final.</li>
            <li>Cada dungeon dá 3KK de XP, e você não perde XP nem Bless. Pode tentar quantas vezes quiser.</li>
        </ul>
    </div>

    <div class="dungeons">
        <?php foreach ($dungeons as $i => $d): ?>
        <article class="dungeon glass tilt" id="<?= e($d['id']) ?>" data-reveal style="--d: <?= $i * 80 ?>ms">
            <header class="dungeon-top">
                <div>
                    <p class="kicker">Dungeon <?= $i + 1 ?>/4 · Mt. Silver 150+</p>
                    <h3><?= e($d['name']) ?></h3>
                </div>
                <?= big_sprite($d['entrance'], null, 'sm') ?>
            </header>
            <div class="dungeon-loc"><span class="muted">Entrada: <?= e($d['entrance']) ?></span><?= coords($d['coordinates']) ?></div>
            <dl class="meters">
                <div><dt>Tempo</dt><dd><span data-count="<?= $d['minutes'] ?>">0</span> min</dd><span class="meter" style="--w: <?= round($d['minutes'] / 75 * 100) ?>%"></span></div>
                <div><dt>Pra derrotar</dt><dd><span data-count="<?= $d['defeats'] ?>">0</span></dd><span class="meter" style="--w: <?= round($d['defeats'] / 172 * 100) ?>%"></span></div>
                <div><dt>Chefe</dt><dd><?= e($d['boss']) ?></dd></div>
            </dl>
            <div class="speedsters">
                <h4>Speedster recomendado</h4>
                <?php foreach ($d['speedsters'] as [$team, $note]): ?>
                    <div class="speed-row"><?php foreach ($team as $p) echo pokemon_entry($p); ?><?php if ($note): ?><span class="tag"><?= e($note) ?></span><?php endif; ?></div>
                <?php endforeach; ?>
                <?php if (!empty($d['tip'])): ?><p class="warn"><?= e($d['tip']) ?></p><?php endif; ?>
            </div>
            <details class="reveal-box">
                <summary><span>Ver os Pokémon e o time do chefe</span><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg></summary>
                <div class="reveal-inner">
                    <h4>Aparecem na dungeon</h4>
                    <ul class="mon-list"><?php foreach ($d['encounters'] as $p): ?><li><?= pokemon_entry($p) ?></li><?php endforeach; ?></ul>
                    <h4>Time do <?= e($d['boss']) ?></h4>
                    <ul class="mon-list"><?php foreach ($d['bossTeam'] as $p): ?><li><?= pokemon_entry($p) ?></li><?php endforeach; ?></ul>
                    <?php if (!empty($d['unconfirmed'])): ?><p class="muted">+ <?= $d['unconfirmed'] ?> Pokémon ainda não identificados.</p><?php endif; ?>
                </div>
            </details>
            <?php if ($d['video']): ?>
                <button type="button" class="btn btn-small" data-video="<?= e($d['video']) ?>" data-title="<?= e($d['name']) ?>">▶ Ver a dungeon inteira</button>
            <?php endif; ?>
        </article>
        <?php endforeach; ?>
    </div>

    <div class="callout glass" data-reveal>
        <div class="callout-icon" aria-hidden="true"><?= big_sprite($meteorCave['entrance']) ?></div>
        <div>
            <h3>Fechou as 4? Meteor Cave</h3>
            <div class="dungeon-loc"><?= coords($meteorCave['coordinates']) ?></div>
            <ol class="steps">
                <li>Encontre o Silver na Meteor Cave e fale com ele.</li>
                <li>Depois da cena, teleporte pra Goldenrod e fale com o Looker no 2º andar da delegacia.</li>
            </ol>
        </div>
    </div>
</section>

<!-- ================= PARTE 3 ================= -->
<section class="part" id="parte-3" aria-labelledby="parte-3-titulo">
    <?= part_head('parte-3', '03', 'Invasão na Liga de Johto', 'Monta o time na delegacia de Goldenrod, limpa os Rockets no caminho até a Liga e vence os quatro duelos.') ?>

    <div class="tips glass" data-reveal>
        <h3><span class="tips-icon">!</span> Antes de falar com o Looker de novo</h3>
        <ul>
            <li>Na segunda conversa com o Looker (2º andar da delegacia), você vai direto pra Liga de Johto com Looker, Red e Blue (Gary). Deixe o time pronto antes.</li>
            <li>Leve speedsters de elementos variados: você controla seu personagem, o Blue, o Red e o Looker, com ajuda dos líderes de ginásio de Johto.</li>
            <li>Derrote todos os Rockets do caminho pra liberar os duelos. Tem checkpoint quando chega neles.</li>
        </ul>
    </div>
    <ul class="stat-row" data-reveal>
        <li class="glass"><strong data-count="50" data-suffix=" min">0</strong><span>pra dungeon</span></li>
        <li class="glass"><strong data-count="6" data-suffix=" min">0</strong><span>por duelo</span></li>
        <li class="glass"><strong data-count="4">0</strong><span>duelos na Liga</span></li>
    </ul>
    <?= video_card($videos['johtoLeague'], 'Os duelos da Liga, um por um') ?>

    <h3 class="block-title" data-reveal>Os 4 duelos</h3>
    <p class="block-sub" data-reveal>Enfrente na ordem. Cada linha mostra o Pokémon do NPC e o que usar contra ele. Moomoo Milk e Medicine liberados; os NPCs não usam Moomoo Milk.</p>
    <div class="versus-grid">
        <?php foreach ($league as $i => $npc): ?>
        <article class="versus glass" data-reveal style="--d: <?= $i * 80 ?>ms">
            <header class="versus-head">
                <span class="versus-num"><?= $i + 1 ?>/<?= count($league) ?></span>
                <h4><?= e($npc['name']) ?></h4>
            </header>
            <ul class="versus-rows">
                <?php foreach ($npc['matchups'] as $m): ?>
                    <li>
                        <span class="vs-side enemy"><?= big_sprite($m[0], null, 'sm') ?><span><?= e($m[0]) ?></span></span>
                        <span class="vs-badge">VS</span>
                        <span class="vs-side ally"><?= big_sprite($m[1], $m[2] ?? null, 'sm') ?><span><?= e($m[1]) ?></span></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </article>
        <?php endforeach; ?>
    </div>
    <div class="prize glass" data-reveal>
        <p class="kicker">Prêmio da Liga</p>
        <ul>
            <li><img src="<?= img('icons/xp.png') ?>" alt=""><strong>5KK de XP</strong></li>
            <li><span class="prize-emoji" aria-hidden="true">📻</span>Radio Tapes <strong>28, 29, 26 e 27</strong></li>
        </ul>
    </div>
</section>

<!-- ================= PARTE 4 ================= -->
<section class="part" id="parte-4" aria-labelledby="parte-4-titulo">
    <?= part_head('parte-4', '04', 'Na trilha do Celebi', 'Segue as pistas da Rocket até o Mt. Quena, fecha a dungeon do Celebi e encara o Mecha Rhyperior.') ?>

    <ol class="path">
        <?php foreach ($celebiSteps as $i => $step): ?>
        <li class="path-step" data-reveal style="--d: <?= $i * 70 ?>ms">
            <span class="path-dot" aria-hidden="true"><?= $i + 1 ?></span>
            <div class="glass path-card">
                <div class="path-top">
                    <h4><?= e($step['title']) ?></h4>
                    <?= $step['pokemon'] ? big_sprite($step['pokemon'], null, 'xs') : '' ?>
                </div>
                <?= $step['coordinates'] ? '<div class="dungeon-loc">' . coords($step['coordinates']) . '</div>' : '' ?>
                <ul class="steps"><?php foreach ($step['steps'] as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ul>
            </div>
        </li>
        <?php endforeach; ?>
    </ol>

    <h3 class="block-title" data-reveal>Dungeon do Celebi</h3>
    <p class="block-sub" data-reveal>Aqui você joga com o Celebi. São três andares e 40 minutos no relógio.</p>
    <?= video_card($videos['celebiDungeon'], 'Dungeon do Celebi completa', '', 'Spoiler') ?>
    <div class="callout glass" data-reveal>
        <div class="callout-icon" aria-hidden="true"><?= big_sprite('Celebi') ?></div>
        <div>
            <h3>Jogando de Celebi</h3>
            <ul class="steps">
                <li>Abuse da cura e da invulnerabilidade do Celebi.</li>
                <li>A dungeon não tem armadilhas.</li>
                <li><strong>Dica não confirmada:</strong> dizem que o Kasib Lum Tea funciona no Celebi. Pode mudar com atualizações.</li>
            </ul>
        </div>
    </div>
    <ol class="floors">
        <?php foreach ($celebiFloors as $i => $f): ?>
            <li class="floor glass tilt" data-reveal style="--d: <?= $i * 90 ?>ms">
                <span class="floor-n"><?= $f['floor'] ?>º</span>
                <p class="kicker">andar</p>
                <p class="floor-meta"><strong><?= $f['enemies'] ?></strong> inimigos · chefe <?= e($f['boss']) ?></p>
                <p class="muted"><?= e($f['tip']) ?></p>
            </li>
        <?php endforeach; ?>
    </ol>
    <div class="prize glass" data-reveal>
        <p class="kicker">Prêmio do 3º andar</p>
        <ul>
            <li><img src="<?= img('icons/xp.png') ?>" alt=""><strong>5KK de XP</strong></li>
            <li><span class="prize-emoji" aria-hidden="true">📻</span><strong>Radio Tape Number 030</strong></li>
        </ul>
        <p class="muted">Fale com o Celebi depois do andar. Tem checkpoint antes da Mystery Dungeon do Mecha Rhyperior.</p>
    </div>

    <h3 class="block-title" data-reveal>Chefe: Mecha Rhyperior</h3>
    <?= video_card($videos['mechaRhyperior'], 'Mecha Rhyperior', '', 'Chefe') ?>
    <ul class="stat-row" data-reveal>
        <li class="glass"><strong data-count="6" data-suffix=" min">0</strong><span>de luta</span></li>
        <li class="glass"><strong>N · H · E</strong><span>Normal, Hard e Extreme</span></li>
        <li class="glass"><strong>Neutro</strong><span>elemento e dano do chefe · Berry e Food liberados</span></li>
    </ul>
</section>

<!-- ================= PARTE 5 ================= -->
<section class="part" id="parte-5" aria-labelledby="parte-5-titulo">
    <?= part_head('parte-5', '05', 'Batalha na nave Rocket', 'Depois do Mecha Rhyperior, assista à cena e interaja com o monitor que o Celebi indicar. A luta começa na nave.') ?>
    <ul class="stat-row" data-reveal>
        <li class="glass"><strong>7min 30s</strong><span>de batalha</span></li>
        <li class="glass"><strong>Extreme</strong><span>dificuldade única</span></li>
        <li class="glass"><strong data-count="5">0</strong><span>Gold Rocket Coins + 3KK de XP</span></li>
    </ul>
    <?= video_card($videos['airship'], 'A luta na nave', '', 'Chefe') ?>
    <div class="callout glass airship" data-reveal>
        <div>
            <h3>Como funciona</h3>
            <div class="airship-mon"><?= pokemon_entry('Mewtwo') ?></div>
            <ul class="steps">
                <li>Você controla o Mewtwo, que tem cura e Tri-Vision.</li>
                <li>Desvie dos ataques e das Rocket Machines que aparecem no meio da luta.</li>
                <li><strong>Vento:</strong> as hélices sopram nas faixas de cima e de baixo. Só a faixa do meio é segura.</li>
            </ul>
        </div>
        <figure class="wind" aria-label="Esquema: vento em cima e embaixo, faixa do meio segura">
            <div class="wind-lane wind-top"></div>
            <div class="wind-safe"><img src="<?= img('mewtwo.png') ?>" alt="" class="wind-mon"><span>faixa segura</span></div>
            <div class="wind-lane wind-bottom"></div>
        </figure>
    </div>
    <div class="tips glass" data-reveal>
        <h3><span class="tips-icon">→</span> Depois da luta</h3>
        <ol>
            <li>O Giovanni aparece em cima da nave e começa uma cena.</li>
            <li>Depois da cena, você é teleportado pra Goldenrod.</li>
            <li>Vá à delegacia e fale com o Looker no 2º andar.</li>
        </ol>
    </div>
</section>

<!-- ================= PARTE 6 ================= -->
<section class="part" id="parte-6" aria-labelledby="parte-6-titulo">
    <?= part_head('parte-6', '06', 'Infiltração no QG', 'Entra pelo bueiro de Olivine vestindo a roupa Rocket que você ganhou na Radio Tower. É stealth, é tempo, é tensão.') ?>
    <?= video_card($videos['headquarters'], 'O QG inteiro', '', 'Spoiler') ?>

    <div class="tips glass" data-reveal>
        <h3><span class="tips-icon">!</span> Entrada</h3>
        <ul>
            <li>Entre no bueiro e voe até <?= coords('2568, 30338, 9') ?></li>
            <li>A dungeon dura <strong>1h10</strong>. Leve speedsters variados.</li>
            <li><strong>Não dá pra colocar Device dentro da dungeon.</strong></li>
        </ul>
    </div>

    <ol class="path">
        <li class="path-step" data-reveal>
            <span class="path-dot" aria-hidden="true">1</span>
            <div class="glass path-card">
                <h4>Primeira fase</h4>
                <ul class="steps">
                    <li>Fuja dos Rockets, das câmeras e das armadilhas que explodem no chão.</li>
                    <li>Pisou na marcação vermelha, volta pro começo. E o cronômetro não para.</li>
                    <li>A explosão do Electrode tira metade da sua vida e derruba seu Pokémon na hora. A vida não regenera aqui dentro.</li>
                    <li>Vá pro sul e interaja com o Rocket em <?= coords('8047, 29464, 6') ?></li>
                    <li>Siga até <?= coords('8064, 29452, 6') ?> pro duelo contra Butch e Cassidy. Use speedsters, como na Rocket Hideout.</li>
                </ul>
            </div>
        </li>
    </ol>

    <?php
    $renderDuel = function (string $title, array $names, ?string $vod = null) use ($hqTeams) { ?>
        <article class="duo glass" data-reveal>
            <header class="duo-head">
                <h3><?= e($title) ?></h3>
                <div class="duo-aces" aria-hidden="true">
                    <?= big_sprite($hqTeams[$names[0]][count($hqTeams[$names[0]]) - 1]) ?>
                    <span class="vs-badge">VS</span>
                    <?= big_sprite($hqTeams[$names[1]][0]) ?>
                </div>
            </header>
            <div class="duo-rosters">
                <?php foreach ($names as $name): ?>
                    <div><h4><?= e($name) ?></h4><ul class="mon-list one-col"><?php foreach ($hqTeams[$name] as $p): ?><li><?= pokemon_entry($p) ?></li><?php endforeach; ?></ul></div>
                <?php endforeach; ?>
            </div>
            <?php if ($vod): ?><a class="link" href="<?= e($vod) ?>" target="_blank" rel="noreferrer">Ver o VOD do MassRoon ↗</a><?php endif; ?>
        </article>
    <?php };
    $renderDuel('Duelo: Butch e Cassidy', ['Butch', 'Cassidy']);
    ?>

    <ol class="path">
        <li class="path-step" data-reveal>
            <span class="path-dot" aria-hidden="true">2</span>
            <div class="glass path-card">
                <h4>Pega o pé de cabra</h4>
                <ul class="steps">
                    <li>Venceu? Pegue o pé de cabra em <?= coords('8059, 29457, 6') ?></li>
                    <li>Volte ao Rocket do começo e use o pé de cabra nele em <?= coords('8040, 29459, 6') ?></li>
                    <li>Siga pela passagem da direita pra ver a interação com o mapa.</li>
                </ul>
            </div>
        </li>
        <li class="path-step" data-reveal>
            <span class="path-dot" aria-hidden="true">3</span>
            <div class="glass path-card">
                <h4>Segunda fase</h4>
                <ul class="steps">
                    <li>Se uma câmera te pegar, você fica com 50% de vida.</li>
                    <li>Se um NPC te pegar, rola um duelo de três Pokémon ali mesmo. Desvie dos dois ou derrote quem te pegou.</li>
                    <li>Os NPCs ficam em <?= coords('8116, 29452, 6') ?> e <?= coords('8133, 29452, 6') ?></li>
                    <li>Entre na sala com a chave e pegue o Card em cima da mesa em <?= coords('8127, 29458, 6') ?></li>
                    <li>Fale com o Chef Roux em <?= coords('8197, 29437, 6') ?>. Jessie, James e Meowth aparecem.</li>
                    <li>Depois da cena, siga a dupla até o refeitório. As ilhas de comida são pontos seguros.</li>
                </ul>
            </div>
        </li>
    </ol>
    <?php $renderDuel('Duelo: Jessie e James', ['Jessie', 'James'], twitch_vod($vods['a'], '7:18:51')); ?>
    <p class="block-sub" data-reveal>Prêmio: os cards da Jessie e do James.</p>
</section>

<!-- ================= PARTES 7 A 10 ================= -->
<?php
$bossSprites = [7 => 'Mega Charizard X', 8 => 'Mega Houndoom', 9 => 'Mewtwo', 10 => 'Mewtwo'];
$titles = [7 => 'Labs dos dez clãs', 8 => 'Os executivos da Rocket', 9 => 'Giovanni e Mewtwo', 10 => 'Mew x Mega Mewtwo Y'];
$leads = [
    7  => 'Depois do QG, a rota passa pelo complexo dos Laboratórios dos Megas, onde ficam as dungeons dos clãs.',
    8  => 'Quatro duelos solo no QG. Nos vídeos do Hyoo, as lutas são feitas com T2.',
    9  => 'Primeiro o duelo com o Giovanni no escritório, depois a batalha na arena psíquica.',
    10 => 'O último confronto antes das recompensas. Agora você é o Mew.',
];
foreach ($laterParts as $part): $n = $part['number']; $nn = str_pad((string) $n, 2, '0', STR_PAD_LEFT); ?>
<section class="part" id="parte-<?= $n ?>" aria-labelledby="parte-<?= $n ?>-titulo">
    <?= part_head('parte-' . $n, $nn, $titles[$n], $leads[$n]) ?>
    <div class="vod-grid">
        <?php foreach ($part['encounters'] as $i => $enc): ?>
            <article class="vod glass tilt" data-reveal style="--d: <?= $i * 70 ?>ms">
                <h3><?= e($enc['title']) ?></h3>
                <p class="muted"><?= e($enc['description']) ?></p>
                <div class="vod-actions">
                    <button type="button" class="btn btn-small" data-video="<?= e($enc['hyoo']) ?>" data-title="<?= e($enc['title']) ?>">▶ Guia do Hyoo</button>
                    <a class="link" href="<?= e(twitch_vod($vods[$enc['vod'][0]], $enc['vod'][1])) ?>" target="_blank" rel="noreferrer">VOD MassRoon · <?= e($enc['vod'][1]) ?> ↗</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php if (!empty($part['duels'])): ?>
        <h3 class="block-title" data-reveal>Pokes que a MKG usa</h3>
        <p class="block-sub" data-reveal>Cada linha mostra o Pokémon do inimigo e quem a gente manda contra ele.</p>
        <div class="versus-grid">
            <?php foreach ($part['duels'] as $boss => $rows): ?>
            <article class="versus glass" data-reveal>
                <header class="versus-head">
                    <span class="versus-num"><?= count($rows) ?>×</span>
                    <h4><?= e($boss) ?></h4>
                </header>
                <ul class="versus-rows">
                    <?php foreach ($rows as [$foe, $foeSlug, $ours, $oursSlug]): ?>
                        <li>
                            <span class="vs-side enemy"><?= big_sprite($foe, $foeSlug, 'sm') ?><span><?= e($foe) ?></span></span>
                            <span class="vs-badge">VS</span>
                            <span class="vs-side ally"><?= big_sprite($ours, $oursSlug, 'sm') ?><span><?= e($ours) ?></span></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($part['labs'])): ?>
        <h3 class="block-title" data-reveal>VOD e speedster por laboratório</h3>
        <p class="block-sub" data-reveal>Clique no clã pra abrir o VOD no ponto certo. Embaixo, o speedster que a MKG indica pra cada lab. Use o ✓ pra marcar as dungeons que você já fez.</p>
        <p class="clan-progress" data-reveal><span class="clan-progress-bar" aria-hidden="true"><span data-tick-bar="labs"></span></span><strong class="clan-count" data-tick-count="labs">0/<?= count($part['labs']) ?></strong> dungeons feitas</p>
        <ul class="lab-grid">
            <?php foreach ($part['labs'] as $i => [$clanName, $vodKey, $time, $speed]):
                $clanColor = '#a855f7';
                foreach ($clans as $c) if ($c['name'] === $clanName) $clanColor = $c['color']; ?>
                <li class="lab-card tilt" data-tick-cell="labs:<?= strtolower($clanName) ?>" data-reveal style="--d: <?= $i * 40 ?>ms; --c: <?= e($clanColor) ?>">
                    <a class="lab" href="<?= e(twitch_vod($vods[$vodKey], $time)) ?>" target="_blank" rel="noreferrer">
                        <img src="<?= img(strtolower($clanName) . '.png') ?>" alt="" width="30" height="30">
                        <span><strong><?= e($clanName) ?></strong><small><?= e($time) ?></small></span>
                        <span class="lab-arrow" aria-hidden="true">↗</span>
                    </a>
                    <div class="lab-speed">
                        <button type="button" class="clan-tick" data-tick="labs:<?= strtolower($clanName) ?>" aria-pressed="false" aria-label="Marcar dungeon <?= e($clanName) ?> como feita" title="Marcar como feita">
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                        </button>
                        <p class="lab-speed-label">Speedster</p>
                        <div class="lab-speed-row">
                            <?php foreach ($speed as $k => [$pName, $pSlug]): ?>
                                <?php if ($k > 0): ?><span class="lab-or">ou</span><?php endif; ?>
                                <figure class="lab-mon"><?= big_sprite($pName, $pSlug, 'xs') ?><figcaption><?= e($pName) ?></figcaption></figure>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <?php if ($n === 10): ?>
        <div class="final-clash" data-reveal>
            <figure class="clash-side"><?= big_sprite('Mew', 'mew', 'mirror') ?><figcaption>Mew <small>você</small></figcaption></figure><span class="vs-badge big">VS</span><figure class="clash-side"><?= big_sprite('Mega Mewtwo Y', 'mega-mewtwo-y') ?><figcaption>Mega Mewtwo Y</figcaption></figure>
        </div>
    <?php endif; ?>
</section>
<?php endforeach; ?>

<!-- ================= RECOMPENSAS ================= -->
<section class="part loot-part" id="loot" aria-labelledby="loot-titulo">
    <?= part_head('loot', '★', 'Hora do loot', 'Tudo o que você ganha por fechar a quest e o que dá pra trocar com as Rocket Coins.') ?>

    <h3 class="block-title" data-reveal>Por concluir</h3>
    <?= loot_grid($rewardsCompletion) ?>
    <p class="block-sub" data-reveal>A experiência depende do seu level:</p>
    <div class="xp-pick"><?= loot_grid($rewardsExperience) ?></div>

    <h3 class="block-title" data-reveal>Bônus do Extreme</h3>
    <p class="block-sub" data-reveal>Feche todos os desafios no Extreme na primeira vez que fizer a quest.</p>
    <?= loot_grid($rewardsExtreme) ?>

    <h3 class="block-title" data-reveal>Loja pós-quest</h3>
    <div class="shop-tabs" role="tablist" aria-label="Moeda">
        <button type="button" role="tab" class="shop-tab" aria-selected="true" data-shop="Gold"><img src="<?= img('icons/gold-coin.png') ?>" alt=""> Gold Rocket Coins</button>
        <button type="button" role="tab" class="shop-tab" aria-selected="false" data-shop="Silver"><img src="<?= img('icons/silver-coin.png') ?>" alt=""> Silver Rocket Coins</button>
    </div>
    <ul class="shop">
        <?php foreach ($exchanges as $x): ?>
            <li class="shop-item glass" data-metal="<?= e($x['metal']) ?>" <?= $x['metal'] === 'Gold' ? '' : 'hidden' ?>>
                <span class="loot-icon"><img src="<?= img($x['icon']) ?>" alt=""></span>
                <div class="shop-info">
                    <strong><?= e($x['name']) ?></strong>
                    <p class="muted"><?= e($x['description']) ?></p>
                </div>
                <div class="shop-price">
                    <span class="price"><img src="<?= img('icons/' . strtolower($x['metal']) . '-coin.png') ?>" alt=""><?= $x['coins'] ?></span>
                    <?php if ($x['cash']): ?><span class="muted">+ <?= e($x['cash']) ?></span><?php endif; ?>
                    <span class="tag"><?= $x['limit'] ? 'limite ' . $x['limit'] . ' por char' : 'sem limite' ?></span>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
</main>

<!-- ================= RODAPÉ ================= -->
<footer class="footer" id="creditos">
    <div class="footer-inner">
        <div class="footer-brand">
            <img src="<?= img('mkg-logo.svg') ?>" alt="" width="56" height="56">
            <div>
                <p class="brand-name">MKG</p>
                <p class="muted">Guia montado pelo clã MKG pra quem tá encarando a Giovanni’s Return Quest. Se ajudou, chama a gente no jogo.</p>
            </div>
        </div>
        <div class="footer-cols">
            <div>
                <h4>Valeu demais</h4>
                <ul>
                    <li><a href="<?= e($hyoo['youtube']) ?>" target="_blank" rel="noreferrer">Hyoo</a>: vídeos-guia e coordenadas</li>
                    <li><a href="https://www.twitch.tv/massroon" target="_blank" rel="noreferrer">MassRoon</a>: rotas e VODs</li>
                    <li><a href="https://viniciuslinck.github.io/giovanni-return-quest/" target="_blank" rel="noreferrer">Guia da comunidade</a>: fonte das informações</li>
                </ul>
            </div>
            <div>
                <h4>Recursos</h4>
                <ul>
                    <li>Sprites e ícones do PokeXGames</li>
                    <li>Prints das rotas via Lightshot</li>
                    <li><a href="https://www.youtube.com/watch?v=<?= e($site['trailer']) ?>" target="_blank" rel="noreferrer">Trailer oficial ↗</a></li>
                </ul>
            </div>
        </div>
    </div>
    <p class="footer-note">Projeto de fã, sem vínculo com o PokeXGames. <a href="#inicio" class="link">Voltar ao topo ↑</a></p>
</footer>

<!-- Gaveta "Meu progresso" -->
<aside class="drawer" id="drawer" aria-label="Meu progresso" hidden>
    <div class="drawer-shade" data-drawer-close></div>
    <div class="drawer-panel glass">
        <header>
            <h2>Meu progresso</h2>
            <button type="button" class="icon-btn" data-drawer-close aria-label="Fechar">×</button>
        </header>
        <div class="drawer-ring">
            <svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="52"/><circle class="ring-fill" cx="60" cy="60" r="52"/></svg>
            <strong class="drawer-pct">0%</strong>
        </div>
        <ul class="checklist">
            <?php foreach ($parts as $p): ?>
                <li>
                    <button type="button" class="check-item" data-done="<?= e($p['id']) ?>" aria-pressed="false">
                        <span class="done-box" aria-hidden="true"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 5 5 9-10"/></svg></span>
                        <span class="check-n"><?= e($p['n']) ?></span><?= e($p['label']) ?>
                    </button>
                    <a href="#<?= e($p['id']) ?>" class="check-go" data-drawer-close aria-label="Ir para <?= e($p['label']) ?>">→</a>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="muted small">Fica salvo neste navegador.</p>
        <button type="button" class="btn btn-ghost btn-small" data-reset>Zerar progresso</button>
    </div>
</aside>

<!-- Modal de vídeo -->
<dialog class="player" id="player" aria-labelledby="player-title">
    <div class="player-panel glass">
        <header>
            <h2 id="player-title"></h2>
            <button type="button" class="icon-btn" data-close aria-label="Fechar vídeo">×</button>
        </header>
        <div class="player-frame"></div>
        <a class="link" id="player-link" target="_blank" rel="noreferrer">Abrir no YouTube ↗</a>
    </div>
</dialog>

<div class="toast" role="status" aria-live="polite"></div>
<canvas class="confetti" aria-hidden="true"></canvas>
<script src="<?= $v('assets/js/app.js') ?>"></script>
</body>
</html>
