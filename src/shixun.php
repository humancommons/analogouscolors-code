<?php
/**
 * src/shixun.php — 声训回填资产（name 第5批·附录③《释名·释采帛》，东汉·刘熙）。
 * 纪律：只收逐字可核且色名对应明确者（17 条）；蒸栗因与已入库“烝栗”异文歧义不回填。
 * 原句逐字取自供料表（识典古籍卷四）；今注/英释为本站撰写。渲染入口唯一：SHENGXUN。
 */
declare(strict_types=1);
const SHENGXUN = [
    'qing' => ['q' => '青，生也，象物生时色也。', 'zh' => '以“生”释“青”：万物萌发时的颜色——青是生命力本身。', 'en' => '“Qing (blue-green) is 生 (sheng, ‘to grow’): the color things take on as they sprout.” — a Han-era sound gloss binding the hue to growth itself.'],
    'chi'  => ['q' => '赤，赫也，太阳之色也。', 'zh' => '以“赫”释“赤”：炽烈显赫，正是太阳之色。', 'en' => '“Chi (red) is 赫 (he, ‘flaming’): the color of the sun at its blaze.” The gloss pairs the word with heat and glaring brightness.'],
    'huang'=> ['q' => '黄，晃也，犹晃晃象日光色也。', 'zh' => '以“晃”释“黄”：光动摇曳，如日色晃人眼。', 'en' => '“Huang (yellow) is 晃 (huang, ‘radiant’): shimmering like the color of sunlight.” The gloss turns the hue into light in motion.'],
    'bai'  => ['q' => '白，启也，如冰启时色也。', 'zh' => '以“启”释“白”：冰裂开解时的透亮之色。', 'en' => '“Bai (white) is 启 (qi, ‘to open’): the color of ice as it first thaws and clears.” Whitening is framed as opening up.'],
    'hei'  => ['q' => '黑，晦也，如晦冥时色也。', 'zh' => '以“晦”释“黑”：昏暗冥茫，天色将暮。', 'en' => '“Hei (black) is 晦 (hui, ‘dim’): the color of deep dusk.” A gloss that names black as a time of day.'],
    'jiang'=> ['q' => '绛，工也，染之难得色，以得色为工也。', 'zh' => '以“工”释“绛”：此红极难染成，染得成便是好工。', 'en' => '“Jiang (crimson) is 工 (gong, ‘craft’): the dye is hard to hit — reaching its color is the craft.” The word records a workshop’s pride.'],
    'zi'   => ['q' => '紫，疵也，非正色，五色之疵瑕以惑人者也。', 'zh' => '以“疵”释“紫”：间色而非正色，儒家色彩秩序里的“瑕疵”——声训里存着观念史。', 'en' => '“Zi (purple) is 疵 (ci, ‘flaw’): not an orthodox hue, but the blemish among the five colors that dazzles people.” The gloss preserves Confucian color hierarchy — record, not endorsement.'],
    'hong' => ['q' => '红，绛也，白色之似绛者也。', 'zh' => '以“绛”释“红”：浅赤——白地里透出的那种似绛非绛。古之“红”近今之粉红。', 'en' => '“Hong is 绛 (jiang, ‘crimson’): a whiteness that resembles crimson.” Classical hong is far paler than modern red — closer to pink.'],
    'xiang'=> ['q' => '缃，桑也，如桑叶初生之色也。', 'zh' => '以“桑”释“缃”：桑叶初生之浅黄，帛色与农事同名。', 'en' => '“Xiang (light tan) is 桑 (sang, ‘mulberry’): the color of mulberry leaves when they first bud.” Silk naming rooted in sericulture.'],
    'lv'   => ['q' => '绿，浏也。荆泉之水，于上视之，浏然绿色，此似之也。', 'zh' => '以“浏”释“绿”：俯视荆泉之水，清而渊然——绿是水的颜色。', 'en' => '“Lü (green) is 浏 (liu, ‘clear-depth’): looking down into the Jing spring, the water shows a clear green — that is the color.” Green is learned from water, not leaves.'],
    'piao' => ['q' => '缥，犹漂漂，浅青色也。', 'zh' => '以“漂”释“缥”：如水中漂絮，青之浅浅者。', 'en' => '“Piao (pale azure) is 漂 (piao, ‘floating’): faintly floating — a light bluish green.” The famous pale blue of southern porcelain glazes has its word here.'],
    'gan'  => ['q' => '绀，含也，青而含赤色也。', 'zh' => '以“含”释“绀”：青中藏赤，含而未露。', 'en' => '“Gan (dark blue) is 含 (han, ‘to hold’): a blue that holds red within.” The compound tint named by what it conceals.'],
    'zi1'  => ['q' => '缁，滓也。泥之黑者曰滓，此色然也。', 'zh' => '以“滓”释“缁”：黑如沉泥——《诗经》“缁衣”之缁。', 'en' => '“Zi (dark) is 滓 (zi, ‘silt’): the blackness of mud — that is this color.” The ceremonial robe-black of the Odes.'],
    'zao'  => ['q' => '皂，早也。日未出时早起，视物皆黑，此色如之也。', 'zh' => '以“早”释“皂”：天未亮时早起视物皆黑——一个破晓时分的名。', 'en' => '“Zao (dark) is 早 (zao, ‘early’): rising before sunrise, everything looks black — the color is like that.” Black named at dawn.'],
    'su'   => ['q' => '素，朴素也……物不加饰，皆自谓之素，此色然也。', 'zh' => '释“素”为不加装饰：本色、白绢——“素”是未添加之物的颜色。', 'en' => '“Su (plain) is unadorned: whatever bears no decoration is called su — that is the color.” The aesthetic of plainness is already in the gloss.'],
    'wan'  => ['q' => '纨，涣也，细泽有光，焕焕然也。', 'zh' => '以“涣”释“纨”：细绢润泽，光华涣散——纨绔的纨。', 'en' => '“Wan (fine silk) is 涣 (huan, ‘diffusing’): fine, glossy, its light spread softly.” The silk of “silk-pants” heirs, defined by its sheen.'],
    'lian' => ['q' => '练，烂也，煮使委烂也。', 'zh' => '以“烂”释“练”：煮生丝使之柔软洁白——练是工艺，也是熟白之色。', 'en' => '“Lian (boiled silk) is 烂 (lan, ‘softened’): boiled until supple.” The gloss names the process that yields the color — the fifth-batch record marks it “already cited in batch 1,” so this line is enhancement only.'],
];
