<?php
/**
 * Conteúdo do guia. Para editar o site, altere apenas este arquivo.
 */

$site = [
    'title'       => 'Giovanni’s Return Quest · Guia MKG',
    'description' => 'Guia do clã MKG para a Giovanni’s Return Quest no PokeXGames: os dez NPCs, as dungeons do Mt. Silver, a Liga de Johto, o Celebi e o QG da Rocket.',
    'trailer'     => 'HdiRu1YJ3nE',
];

// Canais do Hyoo (autor dos vídeos-guia)
$hyoo = [
    'twitch'  => 'https://www.twitch.tv/hyoogplays',
    'youtube' => 'https://www.youtube.com/@HyooOficial',
    'kick'    => 'https://kick.com/hyoostream',
];

// IDs dos vídeos do YouTube usados nos cards de vídeo
$videos = [
    'npcs'           => 'HdiRu1YJ3nE',
    'johtoLeague'    => 'B0ToUj6INhs',
    'celebiDungeon'  => '88E05VCCSVc',
    'mechaRhyperior' => 'Pa_xLGouMWU',
    'airship'        => 'jYTInUt94fU',
    'headquarters'   => 'gZXrA0Nwh-w',
];

// VODs da Twitch (MassRoon)
$vods = ['a' => '2942431604', 'b' => '2943184919'];

// Etapas da quest (menu do topo e checklist "Meu progresso")
$parts = [
    ['id' => 'parte-1',  'n' => '01', 'label' => 'NPCs dos clãs'],
    ['id' => 'parte-2',  'n' => '02', 'label' => 'Mt. Silver'],
    ['id' => 'parte-3',  'n' => '03', 'label' => 'Liga de Johto'],
    ['id' => 'parte-4',  'n' => '04', 'label' => 'Rota do Celebi'],
    ['id' => 'parte-5',  'n' => '05', 'label' => 'Nave Rocket'],
    ['id' => 'parte-6',  'n' => '06', 'label' => 'QG da Rocket'],
    ['id' => 'parte-7',  'n' => '07', 'label' => 'Labs dos clãs'],
    ['id' => 'parte-8',  'n' => '08', 'label' => 'Executivos'],
    ['id' => 'parte-9',  'n' => '09', 'label' => 'Giovanni'],
    ['id' => 'parte-10', 'n' => '10', 'label' => 'Mew x Mewtwo'],
    ['id' => 'loot',     'n' => '★',  'label' => 'Recompensas'],
];

/* ---------------------------------------------------------------
 * PARTE 1 — NPCs dos clãs
 * team: [nome, tipo de ataque, sprite]
 * ------------------------------------------------------------- */
$clans = [
    ['name' => 'Volcanic', 'color' => '#e33743', 'route' => [['3132, 30306, 11', null]],
     'team' => [['Alolan Marowak', 'Fogo / Sombrio', 'alolan-marowak', ['TM Shiny Honchkrow', 'shiny-honchkrow', false]], ['Mega Houndoom', 'Fogo', 'mega-houndoom', ['Alolan Golem', 'alolan-golem', false]], ['Hisuian Arcanine', 'Fogo', 'hisuian-arcanine', ['TM Shiny Marowak', 'shiny-marowak', true]]]],
    ['name' => 'Orebound', 'color' => '#d8ad7b', 'route' => [['3618, 30065, 9', null]],
     'team' => [['Crystal Onix TM', 'Pedra', 'crystal-onix', ['TM Shiny Machamp', 'shiny-machamp', false]], ['Shiny Magcargo TM', 'Pedra', 'shiny-magcargo', ['TM Shiny Marowak', 'shiny-marowak', true]], ['Ursaluna (T1H)', 'Terra', 'ursaluna', ['TM Shiny Venusaur', 'shiny-venusaur', false]]]],
    ['name' => 'Psycraft', 'color' => '#f69bd4', 'route' => [['2897, 30517, 9', null]],
     'team' => [['Mega Altaria TM Fada', 'Fada', 'mega-altaria', ['TM Shiny Tentacruel', 'shiny-tentacruel', false]], ['Metagross', 'Aço', 'metagross', ['TM Shiny Charizard', 'shiny-charizard', false]], ['Wyrdeer', 'Psíquico', 'wyrdeer', ['TM Shiny Honchkrow', 'shiny-honchkrow', true]]]],
    ['name' => 'Raibolt', 'color' => '#ffd54f', 'route' => [['2641, 30362, 6', 'Dentro do Farol de Olivine. Clique com o botão direito na porta.']],
     'screenshot' => 'https://prnt.sc/jpBY6x2QU6Dm',
     'team' => [['Shiny Lanturn', 'Água / Elétrico', 'shiny-lanturn', ['TM Shiny Venusaur', 'shiny-venusaur', true]], ['Shiny Zebstrika', 'Elétrico', 'shiny-zebstrika', ['TM Shiny Marowak', 'shiny-marowak', false]], ['Shiny Rotom Frost', 'Gelo', 'shiny-rotom-frost', ['TM Shiny Charizard', 'shiny-charizard', false]]]],
    ['name' => 'Wingeon', 'color' => '#82d6f5', 'route' => [['3546, 30009, 3', null]],
     'team' => [['Mega Charizard X', 'Dragão', 'mega-charizard-x', ['TM Altaria Dragão', 'altaria', true]], ['Aerodactyl', 'Pedra', 'aerodactyl', ['TM Shiny Eelektross', 'shiny-eelektross', false]], ['Shiny Mantine', 'Água', 'shiny-mantine', ['TM Shiny Raichu', 'shiny-raichu', false]]]],
    ['name' => 'Naturia', 'color' => '#83dd89', 'route' => [['2397, 30052, 9', 'Na entrada da cachoeira.']],
     'screenshot' => 'https://prnt.sc/bWaeISA0Abpn',
     'team' => [['Mega Heracross', 'Lutador', 'mega-heracross', ['TM Elite Pato', 'elite-farfetchd', false]], ['Mega Victreebel', 'Veneno', 'mega-victreebel', ['TM Shiny Gallade', 'shiny-gallade', false]], ['Shiny Scyther', 'Inseto', 'shiny-scyther', ['TM Shiny Charizard', 'shiny-charizard', true]]]],
    ['name' => 'Ironhard', 'color' => '#b7c5d9', 'route' => [['2548, 30900, 8', 'No buraco da caverna de Aggron.']],
     'team' => [['Shiny Scizor', 'Aço', 'shiny-scizor', ['TM Shiny Charizard', 'shiny-charizard', false]], ['Heatran', 'Fogo / Aço', 'heatran', ['TM Shiny Marowak', 'shiny-marowak', true]], ['Shiny Magnezone', 'Elétrico', 'shiny-magnezone', ['TM Shiny Torterra', 'shiny-torterra', false]]]],
    ['name' => 'Malefic', 'color' => '#bc9ef4', 'route' => [['2626, 31330, 10', null]],
     'team' => [['Overqwil', 'Veneno', 'overqwil', ['TM Shiny Marowak', 'shiny-marowak', false]], ['Shiny Weavile', 'Sombrio', 'shiny-weavile', ['TM Shiny Machamp', 'shiny-machamp', false]], ['TM Shiny Muk', 'Veneno', 'shiny-muk', ['TM Shiny Gallade', 'shiny-gallade', true]]]],
    ['name' => 'Seavell', 'color' => '#79bcff', 'route' => [['3356, 29970, 9', 'Use Cut na entrada.'], ['3373, 30013, 7', 'Depois, siga até o NPC.']],
     'team' => [['Shiny Lapras', 'Água', 'shiny-lapras', ['TM Shiny Eelektross', 'shiny-eelektross', false]], ['Shiny Kingdra', 'Água / Dragão', 'shiny-kingdra', ['TM Altaria Dragão', 'altaria', false]], ['TM Milotic', 'Água', 'milotic', ['TM Shiny Raichu', 'shiny-raichu', true]]]],
    ['name' => 'Gardestrike', 'color' => '#f3a177', 'route' => [['2328, 30446, 5', 'Dentro do Safari de Johto.']],
     'team' => [['Shiny Heracross', 'Lutador', 'shiny-heracross', ['TM Shiny Gallade', 'shiny-gallade', false]], ['Bloodmoon Ursaluna', 'Terra', 'bloodmoon-ursaluna', ['TM Shiny Venusaur', 'shiny-venusaur', true]], ['TM Mega Lucario Lutador', 'Lutador', 'mega-lucario', ['TM Elite Pato', 'elite-farfetchd', false]]]],
];

$part1Rewards = [
    ['name' => 'Normal',  'coins' => 1],
    ['name' => 'Hard',    'coins' => 2],
    ['name' => 'Extreme', 'coins' => 3],
];

/* ---------------------------------------------------------------
 * PARTE 2 — Dungeons do Mt. Silver
 * ------------------------------------------------------------- */
$dungeons = [
    ['id' => 'silent-chasm', 'name' => 'Silent Chasm', 'entrance' => 'Bellossom', 'coordinates' => '2145, 36970, 4',
     'minutes' => 55, 'defeats' => 152, 'video' => 'Uv-S10k2loE',
     'speedsters' => [[['Boltund'], 'Melhor opção'], [['Sudowoodo', 'Rapidash'], 'Alternativa']],
     'encounters' => ['Shiny Butterfree', 'Shiny Noctowl', 'Skarmory', 'Shiny Skarmory', 'Mega Skarmory', 'Shiny Fearow', 'Mega Pidgeot', 'Elite Farfetch’d'],
     'boss' => 'Proton', 'bossTeam' => ['Shiny Butterfree', 'Shiny Mega Pidgeot', 'Shiny Noctowl', 'Shiny Fearow', 'Shiny Farfetch’d', 'Shiny Skarmory']],
    ['id' => 'murky-cave', 'name' => 'Murky Cave', 'entrance' => 'Misdreavus', 'coordinates' => '2100, 36419, 4',
     'minutes' => 75, 'defeats' => 172, 'video' => 'uYkxk75a1Zw',
     'speedsters' => [[['Dachsbun', 'Machoke'], null], [['Dachsbun', 'Lucario'], null]],
     'encounters' => ['Shiny Honchkrow', 'Mega Houndoom', 'Shiny Umbreon', 'Shiny Tyranitar', 'Shiny Weavile', 'Shiny Houndoom', 'Shiny Mega Tyranitar'],
     'boss' => 'Archer', 'bossTeam' => ['Shiny Umbreon', 'Shiny Mega Tyranitar', 'Shiny Mega Houndoom', 'Mega Absol'], 'unconfirmed' => 2],
    ['id' => 'abyssal-badlands', 'name' => 'Abyssal Badlands', 'entrance' => 'Crobat', 'coordinates' => '1710, 36337, 5',
     'minutes' => 75, 'defeats' => 156, 'video' => null,
     'speedsters' => [[['Xatu'], null]],
     'encounters' => ['Shiny Venomoth', 'Shiny Qwilfish', 'Shiny Weezing', 'Shiny Mega Victreebel', 'Shiny Venusaur', 'Shiny Arbok', 'Mega Victreebel', 'Shiny Crobat'],
     'boss' => 'Petrel', 'bossTeam' => ['Shiny Qwilfish', 'Shiny Muk', 'Shiny Venomoth', 'Shiny Arbok', 'Shiny Venusaur', 'Shiny Mega Victreebel']],
    ['id' => 'waterfall-cave', 'name' => 'Waterfall Cave', 'entrance' => 'Golduck', 'coordinates' => '1698, 36471, 6',
     'minutes' => 55, 'defeats' => 154, 'video' => null,
     'speedsters' => [[['Boltund'], null]],
     'tip' => 'Leve também um Dachsbun para enfrentar os Mega Feraligatr.',
     'encounters' => ['Shiny Mega Feraligatr', 'Shiny Feraligatr', 'Shiny Slowking', 'Red Gyarados', 'Shiny Lapras', 'Shiny Golduck', 'Shiny Politoed', 'Red Mega Gyarados'],
     'boss' => 'Ariana', 'bossTeam' => ['Shiny Slowking', 'Shiny Mega Feraligatr', 'Shiny Politoed', 'Red Mega Gyarados', 'Shiny Lapras', 'Shiny Golduck']],
];

$meteorCave = ['name' => 'Meteor Cave', 'entrance' => 'Onix', 'coordinates' => '2065, 36666, 6'];

/* ---------------------------------------------------------------
 * PARTE 3 — Liga de Johto
 * matchups: [Pokémon do NPC, use contra ele, sprite opcional]
 * ------------------------------------------------------------- */
$league = [
    ['name' => 'Domino', 'matchups' => [
        ['Shiny Mega Meganium', 'Shiny Mega Pidgeot'],
        ['Shiny Mega Froslass', 'Shiny Mega Gyarados', 'red-mega-gyarados'],
        ['Shiny Mega Clefable', 'Shiny Mega Blastoise']]],
    ['name' => 'Carr', 'matchups' => [
        ['Shiny Mega Skarmory', 'Shiny Mega Charizard Y'],
        ['Shiny Mega Excadrill', 'Shiny Mega Charizard X'],
        ['Shiny Mega Barbaracle', 'Shiny Mega Venusaur']]],
    ['name' => 'Orm', 'matchups' => [
        ['Shiny Mega Victreebel', 'Shiny Mega Blaziken'],
        ['Shiny Mega Hawlucha', 'Shiny Mega Dragonite'],
        ['Shiny Mega Drampa', 'Shiny Mega Lucario']]],
    ['name' => 'Sird', 'matchups' => [
        ['Shiny Mega Starmie', 'Shiny Mega Sableye'],
        ['Shiny Mega Feraligatr', 'Shiny Mega Ampharos'],
        ['Shiny Mega Chandelure', 'Shiny Mega Tyranitar']]],
];

/* ---------------------------------------------------------------
 * PARTE 4 — Rota do Celebi
 * ------------------------------------------------------------- */
$celebiSteps = [
    ['title' => 'Goldenrod e Lake of Life', 'pokemon' => 'Celebi', 'coordinates' => null, 'steps' => [
        'Depois das cenas da Liga, volte à delegacia de Goldenrod e fale com Looker.',
        'Vá ao Lake of Life e fale com Celebi. Ele concordará em ajudar.']],
    ['title' => 'Meteor Cave', 'pokemon' => null, 'coordinates' => '2065, 36666, 6', 'steps' => [
        'No Mt. Silver, entre na Meteor Cave e interaja com a partícula.',
        'Na cena com Celebi e a Equipe Rocket, Giovanni manda um dos membros destruir as provas em uma caverna.']],
    ['title' => 'Tohjo Falls', 'pokemon' => 'Celebi', 'coordinates' => '3740, 30499, 6', 'steps' => [
        'A caverna fica à direita de New Bark, ao lado da dungeon de Mega Shard.',
        'Passe por trás da cachoeira e siga para o norte. Clique com o botão direito na entrada da caverna.',
        'Fale com Celebi e assista às cenas para receber Giovanni’s Notes.']],
    ['title' => 'New Island', 'pokemon' => 'Mewtwo', 'coordinates' => null, 'steps' => [
        'Vá até New Island, a ilha do Mewtwo em Kanto, e voe até a parte superior, onde há uma ampulheta girando.',
        'Assista à cena. No fim, Mewtwo vai indicar o Mt. Quena, em Johto.']],
    ['title' => 'Mt. Quena', 'pokemon' => 'Celebi', 'coordinates' => '1913, 30988, 6', 'steps' => [
        'Encontre Celebi no Mt. Quena para iniciar a dungeon em que você controla o Pokémon.']],
];

$celebiFloors = [
    ['floor' => 1, 'enemies' => 44, 'boss' => 'Mecha Marauder', 'tip' => 'Atraia no máximo cinco robôs de cada vez. Deixe o Mecha Marauder por último. As mecânicas são semelhantes às da Mystery Dungeon.'],
    ['floor' => 2, 'enemies' => 45, 'boss' => 'Mecha Marauder', 'tip' => 'Os inimigos comuns são os mesmos robôs do primeiro andar. O Mecha Marauder é o último inimigo a derrotar.'],
    ['floor' => 3, 'enemies' => 32, 'boss' => 'Mecha Meowth',   'tip' => 'O último inimigo é o Mecha Meowth, com mecânicas semelhantes às da Mystery Dungeon da Muchmoney.'],
];

/* ---------------------------------------------------------------
 * PARTE 6 — Quartel-general
 * ------------------------------------------------------------- */
$hqTeams = [
    'Butch'   => ['Mega Aggron', 'Mega Blastoise', 'Shiny Mega Camerupt', 'Shiny Shuckle', 'Shiny Mega Metagross', 'Shiny Mega Blaziken'],
    'Cassidy' => ['Shiny Mega Houndoom', 'Shiny Granbull', 'Shiny Mega Sceptile', 'Shiny Salamence', 'Shiny Mega Sableye', 'Shiny Tentacruel'],
    'Jessie'  => ['Shiny Arbok', 'Shiny Mega Eelektross', 'Shiny Mega Lucario', 'Shiny Mega Ampharos', 'Wobbuffet', 'Golden Mega Steelix'],
    'James'   => ['Shiny Mega Dragonite', 'Shiny Mega Victreebel', 'Shiny Tangrowth', 'Mega Gyarados', 'Shiny Electivire', 'Shiny Weezing'],
];

/* ---------------------------------------------------------------
 * PARTES 7 a 10 — vídeos (VODs)
 * ------------------------------------------------------------- */
$laterParts = [
    ['number' => 7, 'title' => 'Dungeons dos dez clãs',
     'intro' => 'Depois do quartel-general, acompanhe a passagem pelo complexo dos Laboratórios dos Megas, onde ficam as dungeons dos clãs.',
     // [clã, vod, tempo, speedsters indicados (alternativas)]
     'labs' => [['Volcanic', 'a', '9:04:00', [['Sudowoodo', 'sudowoodo']]],
                ['Seavell', 'a', '10:00:00', [['Boltund', 'boltund']]],
                ['Wingeon', 'b', '1:04:00', [['Boltund', 'boltund']]],
                ['Raibolt', 'b', '2:09:00', [['Golden Steelix', 'golden-mega-steelix']]],
                ['Ironhard', 'b', '2:35:00', [['Shiny Gengar', 'shiny-gengar'], ['Golden Steelix', 'golden-mega-steelix']]],
                ['Psycraft', 'b', '3:14:00', [['Liepard', 'liepard']]],
                ['Orebound', 'b', '4:06:00', [['Golden Steelix', 'golden-mega-steelix']]],
                ['Malefic', 'b', '4:32:00', [['Golden Steelix', 'golden-mega-steelix'], ['Liepard', 'liepard']]],
                ['Gardestrike', 'b', '4:58:00', [['Shiny Swellow', 'shiny-swellow']]],
                ['Naturia', 'b', '5:11:00', [['Shiny Swellow', 'shiny-swellow']]]],
     'encounters' => [['title' => 'Laboratórios dos Megas', 'description' => 'Siga pelos corredores até os terminais dos clãs. A entrada do laboratório Volcanic informa que você pode levar apenas um Pokémon.', 'vod' => ['a', '9:00:49'], 'hyoo' => 'TjTrf-9yW40']]],
    ['number' => 8, 'title' => 'Executivos da Equipe Rocket',
     'intro' => 'Acompanhe os quatro duelos individuais no quartel-general. Os vídeos do Hyoo mostram esses confrontos com T2.',
     // Pokes que a MKG usa em cada executivo: [poke do NPC, sprite, nosso poke, sprite]
     'duels' => [
        'Ariana' => [
            ['Mega Shiny Gardevoir', 'shiny-mega-gardevoir', 'TM Shiny Tentacruel', 'shiny-tentacruel'],
            ['Shiny Milotic', 'shiny-milotic', 'TM Shiny Raichu', 'shiny-raichu'],
            ['Mega Shiny Delphox', 'shiny-delphox', 'TM Shiny Honchkrow', 'shiny-honchkrow'],
            ['Shiny Lopunny', 'shiny-lopunny', 'TM Elite Pato', 'elite-farfetchd'],
            ['Shiny Meowstic', 'shiny-meowstic', 'TM Alolan Raticate', 'alolan-raticate'],
            ['Mega Red Gyarados', 'red-mega-gyarados', 'TM Shiny Machamp', 'shiny-machamp'],
        ],
        'Proton' => [
            ['Shiny Mega Aggron', 'shiny-mega-aggron', 'TM Shiny Charizard', 'shiny-charizard'],
            ['Shiny Mega Swampert', 'shiny-mega-swampert', 'TM Shiny Venusaur', 'shiny-venusaur'],
            ['Shiny Slaking', 'shiny-slaking', 'TM Shiny Machamp', 'shiny-machamp'],
            ['Shiny Mega Pidgeot', 'shiny-mega-pidgeot', 'TM Shiny Raichu', 'shiny-raichu'],
            ['Shiny Mega Scrafty', 'shiny-scrafty', 'Shiny Togekiss', 'shiny-togekiss'],
            ['Shiny Mega Raichu Y', 'shiny-raichu', 'TM Shiny Marowak', 'shiny-marowak'],
        ],
        'Petrel' => [
            ['Shiny Mega Magmortar', 'shiny-magmortar', 'Alolan Golem', 'alolan-golem'],
            ['Shiny Mega Alakazam', 'shiny-mega-alakazam', 'TM Shiny Honchkrow', 'shiny-honchkrow'],
            ['Shiny Mega Scolipede', 'shiny-scolipede', 'TM Elite Pato', 'elite-farfetchd'],
            ['Shiny Mega Manectric', 'shiny-mega-manectric', 'TM Shiny Marowak', 'shiny-marowak'],
            ['Shiny Mega Staraptor', 'shiny-staraptor', 'TM Shiny Raichu', 'shiny-raichu'],
            ['Shiny Mega Lucario Steel', 'shiny-mega-lucario', 'TM Shiny Charizard', 'shiny-charizard'],
        ],
        'Archer' => [
            ['Shiny Dusknoir', 'shiny-dusknoir', 'TM Shiny Honchkrow', 'shiny-honchkrow'],
            ['Shiny Mega Houndoom', 'shiny-mega-houndoom', 'TM Shiny Marowak', 'shiny-marowak'],
            ['Shiny Mega Greninja', 'shiny-greninja', 'TM Shiny Raichu', 'shiny-raichu'],
            ['Shiny Mega Mawile', 'shiny-mega-mawile', 'TM Shiny Charizard', 'shiny-charizard'],
            ['Shiny Mega Tyranitar', 'shiny-mega-tyranitar', 'TM Shiny Machamp', 'shiny-machamp'],
            ['Mega Absol', 'mega-absol', 'Shiny Togekiss', 'shiny-togekiss'],
        ],
     ],
     'encounters' => [
        ['title' => 'Ariana', 'description' => 'Veja o diálogo com Ariana e a abertura do menu de duelo.', 'vod' => ['b', '6:10:00'], 'hyoo' => 'a52Be3eZ4Gg'],
        ['title' => 'Proton', 'description' => 'O trecho começa no menu de dificuldade do duelo de Proton.', 'vod' => ['b', '7:00:52'], 'hyoo' => 'qhq8qc5MPAU'],
        ['title' => 'Petrel', 'description' => 'O trecho mostra o menu de Petrel antes da batalha.', 'vod' => ['b', '7:29:00'], 'hyoo' => 'xZofbsjiBEk'],
        ['title' => 'Archer', 'description' => 'Abra a gravação no desafio de Archer, depois de Petrel.', 'vod' => ['b', '8:04:00'], 'hyoo' => 'mr3Qme0oJc8']]],
    ['number' => 9, 'title' => 'Giovanni e Mewtwo',
     'intro' => 'O duelo contra Giovanni no escritório antecede a batalha na arena psíquica.',
     'duels' => [
        'Duelo contra Giovanni' => [
            ['Shiny Mega Pyroar', 'shiny-pyroar', 'Alolan Golem', 'alolan-golem'],
            ['Mega Chesnaught', 'chesnaught', 'TM Elite Pato', 'elite-farfetchd'],
            ['Shiny Mega Gengar', 'shiny-mega-gengar', 'TM Alolan Raticate', 'alolan-raticate'],
            ['Shiny Kangaskhan', 'shiny-kangaskhan', 'TM Shiny Machamp', 'shiny-machamp'],
            ['Shiny Mega Golurk', 'shiny-golurk', 'TM Shiny Honchkrow', 'shiny-honchkrow'],
            ['Shiny Rhyperior', 'shiny-rhyperior', 'TM Shiny Venusaur', 'shiny-venusaur'],
        ],
        'Batalha contra Mewtwo' => [
            ['Mewtwo', 'mewtwo', 'TM Shiny Honchkrow', 'shiny-honchkrow'],
        ],
     ],
     'encounters' => [
        ['title' => 'Duelo contra Giovanni', 'description' => 'A gravação abre no menu de dificuldade do duelo individual, no escritório.', 'vod' => ['b', '8:19:00'], 'hyoo' => 't2QkpUSPpho'],
        ['title' => 'Batalha contra Mewtwo e Giovanni', 'description' => 'Veja a transição para a arena psíquica e o início do confronto.', 'vod' => ['b', '9:10:00'], 'hyoo' => 'XmePzcbImWY']]],
    ['number' => 10, 'title' => 'Mew contra Mewtwo',
     'intro' => 'Acompanhe o último confronto antes de consultar as recompensas da quest.',
     'encounters' => [
        ['title' => 'Batalha contra Mega Mewtwo Y', 'description' => 'Você controla Mew no duelo contra Mega Mewtwo Y. Use Shadow Ball e fique de olho nas áreas marcadas no piso.', 'vod' => ['b', '9:28:00'], 'hyoo' => 'yscW0XBPdmQ']]],
];

/* ---------------------------------------------------------------
 * PARTE FINAL — Recompensas
 * ------------------------------------------------------------- */
$rewardsCompletion = [
    ['name' => 'Police Rotom Phone', 'icon' => 'icons/rotom-phone.png', 'description' => 'Contém gravações policiais da investigação do caso Giovanni e permite refazer os desafios da investigação.'],
    ['name' => 'Police Prize Box', 'icon' => 'icons/prize-box.png', 'description' => 'Contém uma coleção de TMs da função Causador de Dano Explosivo.'],
    ['name' => 'Team Rocket Survival Backpack', 'icon' => 'icons/backpack.png', 'description' => 'Uma mochila usada por Giovanni durante sua longa ausência.'],
    ['name' => 'Rocket Boss Statue', 'icon' => 'statue.png', 'description' => 'Uma estátua em nome do jogador que completou a quest.'],
    ['name' => 'Premier Ball Charm', 'icon' => 'icons/premier-charm.png', 'description' => 'Aumenta em 10% a chance de captura ao usar uma Premier Ball e desbloqueia um novo efeito de captura para ela.'],
    ['name' => 'Mewtwo’s Psychic Terrain Background Card', 'icon' => 'icons/background-card.png'],
    ['name' => 'Traje Team Rocket Boss', 'icon' => 'rocket-outfit.png'],
    ['name' => '100 Gold Rocket Coins', 'icon' => 'icons/gold-coin.png', 'description' => 'Use para trocar por recompensas pós-quest.'],
    ['name' => 'Avatar Card - Giovanni & Mewtwo', 'icon' => 'icons/avatar-card.png', 'description' => 'Desbloqueia o cartão de avatar de Giovanni e Mewtwo.'],
];

$rewardsExperience = [
    ['name' => '40 KK de Experiência', 'icon' => 'icons/xp.png', 'condition' => 'Abaixo do level 600'],
    ['name' => '20 KK de Improved XP', 'icon' => 'icons/improved-xp.png', 'condition' => 'Level 600 ou mais'],
];

$rewardsExtreme = [
    ['name' => 'Giovanni’s Room Background Card', 'icon' => 'icons/background-card.png'],
    ['name' => '100 Silver Rocket Coins', 'icon' => 'icons/silver-coin.png', 'description' => 'Use para trocar por recompensas pós-quest.'],
    ['name' => '50 Gold Rocket Coins', 'icon' => 'icons/gold-coin.png', 'description' => 'Use para trocar por recompensas pós-quest.'],
    ['name' => 'Avatar Card - Giovanni & Mewtwo', 'icon' => 'icons/avatar-card.png', 'description' => 'Desbloqueia o cartão de avatar de Giovanni e Mewtwo.'],
];

$exchanges = [
    ['name' => 'Team Rocket Suitcase', 'icon' => 'icons/suitcase.png', 'coins' => 500, 'metal' => 'Gold', 'cash' => '50 KK', 'limit' => 3, 'description' => 'Contém uma Mega Stone que concede um Pokémon T1H da função Velocista.'],
    ['name' => 'Condensed Red Energy', 'icon' => 'icons/red-energy.png', 'coins' => 50, 'metal' => 'Gold', 'cash' => null, 'limit' => null, 'description' => 'Recupera 40 de Energia Vermelha.'],
    ['name' => 'Loaded Dice', 'icon' => 'icons/loaded-dice.png', 'coins' => 400, 'metal' => 'Silver', 'cash' => '50 KK', 'limit' => 1, 'description' => 'Aumenta em 20% a chance de encontrar itens raros em Mystery Dungeons.'],
    ['name' => 'Booster Energy', 'icon' => 'icons/booster-energy.png', 'coins' => 200, 'metal' => 'Silver', 'cash' => '20 KK', 'limit' => 1, 'description' => 'Dispositivo da Equipe Rocket que aumenta o boost de um Pokémon de +70 para +80.'],
    ['name' => 'Y-Teleport Upgrade (Tier 7)', 'icon' => 'icons/y-teleport.png', 'coins' => 200, 'metal' => 'Silver', 'cash' => '5 KK', 'limit' => null, 'description' => 'Evolui o Y-Teleport do Tier 6 para o Tier 7.'],
    ['name' => 'Y-Wing Upgrade (Tier 7)', 'icon' => 'icons/y-wing.png', 'coins' => 200, 'metal' => 'Silver', 'cash' => '5 KK', 'limit' => null, 'description' => 'Evolui o Y-Wing do Tier 6 para o Tier 7.'],
];
