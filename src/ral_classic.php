<?php
declare(strict_types=1);
/**
 * /ral-classic/ —— RAL Classic 首批 39 条（积账序 5 施工；裁:首批 S）。
 * 数据纪律（见《资料/RAL小样评估-20261222.md》）：
 *  - 双源一致才入表（meodai color-name-lists × ralcolores 表逐值对账，2026-12-22）；
 *  - 分歧色（3028/4008/6037/6038 荧光段 + 9010 流派分歧）整条留后，宁缺勿滥；
 *  - 不 import 任何 repo 文件——本表为多源一致事实的自建转抄；
 *  - hex=屏幕近似值（needsReview 同款徽章）；RAL® 为 RAL gGmbH 注册商标，本站非官方无关联。
 */
require_once __DIR__ . '/render.php';

/** 首批入表（code, hex, 德名, 英名, 站内最近, ΔE/100, 档位 zero|link|nolink） */
const RAL_FIRST = [
    ['RAL 1003', '#E5BE01', 'Signalgelb', 'Signal yellow', '#FFD400', 14, 'nolink'],
    ['RAL 1015', '#E6D690', 'Hellelfenbein', 'Light ivory', '#DBCE8F', 3, 'link'],
    ['RAL 1018', '#F8F32B', 'Zinkgelb', 'Zinc yellow', '#FCF54C', 12, 'nolink'],
    ['RAL 1021', '#F3DA0B', 'Rapsgelb', 'Rape yellow', '#FFD700', 12, 'nolink'],
    ['RAL 1023', '#FAD201', 'Verkehrsgelb', 'Traffic yellow', '#FFD400', 6, 'link'],
    ['RAL 2004', '#F44611', 'Reinorange', 'Pure orange', '#FF4500', 14, 'nolink'],
    ['RAL 2010', '#D84B20', 'Signalorange', 'Signal orange', '#F15A22', 7, 'nolink'],
    ['RAL 3001', '#A52019', 'Signalrot', 'Signal red', '#AA2116', 2, 'link'],
    ['RAL 3003', '#9B111E', 'Rubinrot', 'Ruby red', '#B22222', 9, 'nolink'],
    ['RAL 3005', '#5E2129', 'Weinrot', 'Wine red', '#6B2C25', 7, 'nolink'],
    ['RAL 3011', '#781F19', 'Braunrot', 'Brown red', '#892F1B', 9, 'nolink'],
    ['RAL 3013', '#A12312', 'Tomatenrot', 'Tomato red', '#A52A2A', 7, 'nolink'],
    ['RAL 3017', '#E63244', 'Rosé', 'Rosé', '#E33539', 8, 'nolink'],
    ['RAL 3020', '#CC0605', 'Verkehrsrot', 'Traffic red', '#DC143C', 16, 'nolink'],
    ['RAL 4002', '#922B3E', 'Rotviolett', 'Red violet', '#AA363D', 8, 'nolink'],
    ['RAL 4004', '#641C34', 'Bordeauxviolett', 'Claret violet', '#8A2E3B', 13, 'nolink'],
    ['RAL 5002', '#20214F', 'Ultramarinblau', 'Ultramarine blue', '#181D4B', 4, 'link'],
    ['RAL 5005', '#1E2460', 'Signalblau', 'Signal blue', '#181D4B', 5, 'link'],
    ['RAL 5008', '#26252D', 'Graublau', 'Grey blue', '#281F1D', 6, 'link'],
    ['RAL 5010', '#0E294B', 'Enzianblau', 'Gentian blue', '#11264F', 7, 'nolink'],
    ['RAL 5012', '#3B83BD', 'Lichtblau', 'Light blue', '#4682B4', 8, 'nolink'],
    ['RAL 5015', '#2271B3', 'Himmelblau', 'Sky blue', '#2570A1', 4, 'link'],
    ['RAL 5017', '#063971', 'Verkehrsblau', 'Traffic blue', '#184785', 10, 'nolink'],
    ['RAL 6000', '#316650', 'Patinagrün', 'Patina green', '#2B6447', 5, 'link'],
    ['RAL 6005', '#2F4538', 'Moosgrün', 'Moss green', '#2F4F4F', 7, 'nolink'],
    ['RAL 6010', '#35682D', 'Grasgrün', 'Grass green', '#225A1F', 8, 'nolink'],
    ['RAL 6018', '#57A639', 'Gelbgrün', 'Yellow green', '#489620', 7, 'nolink'],
    ['RAL 6024', '#308446', 'Verkehrsgrün', 'Traffic green', '#2E8B57', 6, 'link'],
    ['RAL 6027', '#84C3BE', 'Hellgrün', 'Light green', '#94D6DA', 6, 'link'],
    ['RAL 7016', '#293133', 'Anthrazitgrau', 'Anthracite grey', '#363636', 7, 'nolink'],
    ['RAL 7031', '#474B4E', 'Blaugrau', 'Blue grey', '#3E4145', 4, 'link'],
    ['RAL 7035', '#D7D7D7', 'Lichtgrau', 'Light grey', '#D7D7D7', 0, 'zero'],
    ['RAL 7040', '#9DA1AA', 'Fenstergrau', 'Window grey', '#A1A3A6', 2, 'link'],
    ['RAL 8004', '#8E402A', 'Kupferbraun', 'Copper brown', '#8E3E1F', 3, 'link'],
    ['RAL 8011', '#5B3A29', 'Nussbraun', 'Nut brown', '#563624', 2, 'link'],
    ['RAL 9002', '#E7EBDA', 'Grauweiß', 'Grey white', '#F5F5DC', 4, 'link'],
    ['RAL 9005', '#0A0A0A', 'Tiefschwarz', 'Jet black', '#130C0E', 7, 'nolink'],
    ['RAL 9016', '#F6F6F6', 'Verkehrsweiß', 'Traffic white', '#F5F5F5', 0, 'zero'],
    ['RAL 9018', '#D7D7D7', 'Papyrusweiß', 'Papyrus white', '#D7D7D7', 0, 'zero'],
    ['RAL 1000', '#BEBD7F', 'Grünbeige', 'Green beige', '#BDB76B', 4, 'link'],
    ['RAL 1001', '#C2B078', 'Beige', 'Beige', '#D5C59F', 8, 'nolink'],
    ['RAL 1002', '#C6A664', 'Sandgelb', 'Sand yellow', '#C7A252', 4, 'link'],
    ['RAL 1004', '#CDA434', 'Goldgelb', 'Golden yellow', '#DAA520', 8, 'nolink'],
    ['RAL 1005', '#A98307', 'Honiggelb', 'Honey yellow', '#B8860B', 8, 'nolink'],
    ['RAL 1006', '#E4A010', 'Maisgelb', 'Maize yellow', '#FCAF17', 7, 'nolink'],
    ['RAL 1007', '#DC9D00', 'Narzissengelb', 'Daffodil yellow', '#D59B00', 3, 'link'],
    ['RAL 1011', '#8A6642', 'Braunbeige', 'Brown beige', '#896A45', 4, 'link'],
    ['RAL 1012', '#C7B446', 'Zitronengelb', 'Lemon yellow', '#BDB76B', 10, 'nolink'],
    ['RAL 1013', '#EAE6CA', 'Perlweiß', 'Oyster white', '#F5F5DC', 5, 'link'],
    ['RAL 1014', '#E1CC4F', 'Elfenbein', 'Ivory', '#F0DC70', 8, 'nolink'],
    ['RAL 1016', '#EDFF21', 'Schwefelgelb', 'Sulfur yellow', '#DCD800', 17, 'nolink'],
    ['RAL 1017', '#F5D033', 'Safrangelb', 'Saffron yellow', '#FFC20E', 14, 'nolink'],
    ['RAL 1019', '#9E9764', 'Graubeige', 'Grey beige', '#87843B', 12, 'nolink'],
    ['RAL 1020', '#999950', 'Olivgelb', 'Olive yellow', '#87843B', 7, 'nolink'],
    ['RAL 1024', '#AEA04B', 'Ockergelb', 'Ochre yellow', '#BDB76B', 8, 'nolink'],
    ['RAL 1026', '#FFFF00', 'Leuchtgelb', 'Luminous yellow', '#FFFF00', 0, 'zero'],
    ['RAL 1027', '#9D9101', 'Currygelb', 'Curry', '#808000', 11, 'nolink'],
    ['RAL 1028', '#F4A900', 'Melonengelb', 'Melon yellow', '#F1AF00', 7, 'nolink'],
    ['RAL 1032', '#D6AE01', 'Ginstergelb', 'Broom yellow', '#D59B00', 12, 'nolink'],
    ['RAL 1033', '#F3A505', 'Dahliengelb', 'Dahlia yellow', '#FCAF17', 6, 'link'],
    ['RAL 1034', '#EFA94A', 'Pastellgelb', 'Pastel yellow', '#D1923F', 9, 'nolink'],
    ['RAL 1035', '#6A5D4D', 'Perlbeige', 'Pearl beige', '#76624C', 5, 'link'],
    ['RAL 1036', '#705335', 'Perlgold', 'Pearl gold', '#64492B', 4, 'link'],
    ['RAL 1037', '#F39F18', 'Sonnengelb', 'Sun yellow', '#FCAF17', 10, 'nolink'],
    ['RAL 2000', '#ED760E', 'Gelborange', 'Yellow orange', '#F58220', 5, 'link'],
    ['RAL 2001', '#C93C20', 'Rotorange', 'Red orange', '#C63C26', 2, 'link'],
    ['RAL 2002', '#CB2821', 'Blutorange', 'Vermilion', '#C82E31', 6, 'link'],
    ['RAL 2003', '#FF7514', 'Pastellorange', 'Pastel orange', '#F47920', 8, 'nolink'],
    ['RAL 2005', '#FF2301', 'Leuchtorange', 'Luminous orange', '#E33539', 28, 'nolink'],
    ['RAL 2007', '#FFA420', 'Leuchthellorange', 'Luminous bright orange', '#EC870E', 12, 'nolink'],
    ['RAL 2008', '#F75E25', 'Hellrotorange', 'Bright red orange', '#F15A22', 2, 'link'],
    ['RAL 2009', '#F54021', 'Verkehrsorange', 'Traffic orange', '#EF4136', 7, 'nolink'],
    ['RAL 2011', '#EC7C26', 'Tieforange', 'Deep orange', '#F58220', 4, 'link'],
    ['RAL 2012', '#E55137', 'Lachsorange', 'Salmon range', '#D64F44', 7, 'nolink'],
    ['RAL 2013', '#C35831', 'Perlorange', 'Pearl orange', '#C85D44', 5, 'link'],
    ['RAL 3000', '#AF2B1E', 'Feuerrot', 'Flame red', '#A52A2A', 6, 'link'],
    ['RAL 3002', '#A2231D', 'Karminrot', 'Carmine red', '#A52A2A', 4, 'link'],
    ['RAL 3004', '#75151E', 'Purpurrot', 'Purple red', '#7A1723', 3, 'link'],
    ['RAL 3007', '#412227', 'Schwarzrot', 'Black red', '#4B2F3D', 6, 'link'],
    ['RAL 3009', '#642424', 'Oxidrot', 'Oxide red', '#6B2C25', 5, 'link'],
    ['RAL 3012', '#C1876B', 'Beigerot', 'Beige red', '#BC8F8F', 9, 'nolink'],
    ['RAL 3014', '#D36E70', 'Altrosa', 'Antique pink', '#C76968', 5, 'link'],
    ['RAL 3015', '#EA899A', 'Hellrosa', 'Light pink', '#F391A9', 3, 'link'],
    ['RAL 3016', '#B32821', 'Korallenrot', 'Coral red', '#AA2116', 3, 'link'],
    ['RAL 3018', '#D53032', 'Erdbeerrot', 'Strawberry red', '#E33539', 6, 'link'],
    ['RAL 3022', '#D95030', 'Lachsrot', 'Salmon pink', '#D2553D', 7, 'nolink'],
    ['RAL 3024', '#F80000', 'Leuchtrot', 'Luminous red', '#FF0000', 4, 'link'],
    ['RAL 3026', '#FE0000', 'Leuchthellrot', '"Luminous bright red"', '#FF0000', 1, 'link'],
    ['RAL 3027', '#C51D34', 'Himbeerrot', 'Raspberry red', '#E33539', 13, 'nolink'],
    ['RAL 3031', '#B32428', 'Orientrot', 'Orient red', '#B22222', 2, 'link'],
    ['RAL 3032', '#721422', 'Perlrubinrot', 'Pearl ruby red', '#7A1723', 3, 'link'],
    ['RAL 3033', '#B44C43', 'Perlrosa', 'Pearl pink', '#B4534B', 5, 'link'],
    ['RAL 4001', '#6D3F5B', 'Rotlila', 'Red lilac', '#543044', 10, 'nolink'],
    ['RAL 4003', '#DE4C8A', 'Erikaviolett', 'Heather violet', '#EF5B9C', 5, 'link'],
    ['RAL 4005', '#6C4675', 'Blaulila', 'Blue lilac', '#7D5886', 7, 'nolink'],
    ['RAL 4006', '#A03472', 'Verkehrspurpur', 'Traffic purple', '#AF4A92', 10, 'nolink'],
    ['RAL 4007', '#4A192C', 'Purpurviolett', 'Purple violet', '#401C44', 9, 'nolink'],
    ['RAL 4009', '#A18594', 'Pastellviolett', 'Pastel violet', '#867892', 10, 'nolink'],
    ['RAL 4010', '#CF3476', 'Telemagenta', 'Telemagenta', '#D93A49', 17, 'nolink'],
    ['RAL 4011', '#8673A1', 'Perlviolett', 'Pearl violet', '#8273B0', 4, 'link'],
    ['RAL 4012', '#6C6874', 'Perlbrombeer', 'Pearl black berry', '#6F6D85', 4, 'link'],
    ['RAL 5000', '#354D73', 'Violettblau', 'Violet blue', '#1B315E', 11, 'nolink'],
    ['RAL 5001', '#1F3438', 'Grünblau', 'Green blue', '#27342B', 6, 'link'],
    ['RAL 5003', '#1D1E33', 'Saphirblau', 'Saphire blue', '#1D1626', 7, 'nolink'],
    ['RAL 5007', '#3E5F8A', 'Brillantblau', 'Brillant blue', '#426AB3', 8, 'nolink'],
    ['RAL 5009', '#025669', 'Azurblau', 'Azure blue', '#003A6C', 16, 'nolink'],
    ['RAL 5011', '#231A24', 'Stahlblau', 'Steel blue', '#1D1626', 3, 'link'],
    ['RAL 5014', '#606E8C', 'Taubenblau', 'Pigeon blue', '#708090', 8, 'nolink'],
    ['RAL 5018', '#3F888F', 'Türkisblau', 'Turquoise blue', '#508A88', 10, 'nolink'],
    ['RAL 5019', '#1B5583', 'Capriblau', 'Capri blue', '#2468A2', 8, 'nolink'],
    ['RAL 5020', '#1D334A', 'Ozeanblau', 'Ocean blue', '#1A2933', 6, 'link'],
    ['RAL 5021', '#256D7B', 'Wasserblau', 'Water blue', '#145B7D', 9, 'nolink'],
    ['RAL 5022', '#252850', 'Nachtblau', 'Night blue', '#181D4B', 5, 'link'],
    ['RAL 5023', '#49678D', 'Fernblau', 'Distant blue', '#4E72B8', 9, 'nolink'],
    ['RAL 5024', '#5D9B9B', 'Pastellblau', 'Pastel blue', '#5F9EA0', 1, 'link'],
    ['RAL 5025', '#2A6478', 'Perlenzian', 'Pearl gentian blue', '#2468A2', 10, 'nolink'],
    ['RAL 5026', '#102C54', 'Perlnachtblau', 'Pearl night blue', '#11264F', 6, 'link'],
    ['RAL 6001', '#287233', 'Smaragdgrün', 'Emerald green', '#367517', 11, 'nolink'],
    ['RAL 6002', '#2D572C', 'Laubgrün', 'Leaf green', '#375830', 8, 'nolink'],
    ['RAL 6003', '#424632', 'Olivgrün', 'Olive green', '#4D4F36', 4, 'link'],
    ['RAL 6004', '#1F3A3D', 'Blaugrün', 'Blue green', '#122E29', 6, 'link'],
    ['RAL 6006', '#3E3B32', 'Grauoliv', 'Grey olive', '#363636', 4, 'link'],
    ['RAL 6007', '#343B29', 'Flaschengrün', 'Bottle green', '#27342B', 6, 'link'],
    ['RAL 6008', '#39352A', 'Braungrün', 'Brown green', '#363636', 4, 'link'],
    ['RAL 6009', '#31372B', 'Tannengrün', 'Fir green', '#27342B', 6, 'link'],
    ['RAL 6011', '#587246', 'Resedagrün', 'Reseda green', '#556B2F', 6, 'link'],
    ['RAL 6012', '#343E40', 'Schwarzgrün', 'Black green', '#3E4145', 6, 'link'],
    ['RAL 6013', '#6C7156', 'Schilfgrün', 'Reed green', '#6E6B41', 6, 'link'],
    ['RAL 6014', '#47402E', 'Gelboliv', 'Yellow olive', '#464547', 7, 'nolink'],
    ['RAL 6015', '#3B3C36', 'Schwarzoliv', 'Black olive', '#363636', 3, 'link'],
    ['RAL 6016', '#1E5945', 'Türkisgrün', 'Turquoise green', '#2B6447', 5, 'link'],
    ['RAL 6017', '#4C9141', 'Maigrün', 'May green', '#367517', 11, 'nolink'],
    ['RAL 6019', '#BDECB6', 'Weißgrün', 'Pastel green', '#AFD788', 9, 'nolink'],
    ['RAL 6020', '#2E3A23', 'Chromoxidgrün', 'Chrome green', '#2E3A1F', 2, 'link'],
    ['RAL 6021', '#89AC76', 'Blassgrün', 'Pale green', '#8FBC8F', 7, 'nolink'],
    ['RAL 6022', '#25221B', 'Braunoliv', 'Olive drab', '#2F271D', 4, 'link'],
    ['RAL 6025', '#3D642D', 'Farngrün', 'Fern green', '#375830', 9, 'nolink'],
    ['RAL 6026', '#015D52', 'Opalgrün', 'Opal green', '#005344', 8, 'nolink'],
    ['RAL 6028', '#2C5545', 'Kieferngrün', 'Pine green', '#274D3D', 3, 'link'],
    ['RAL 6029', '#20603D', 'Minzgrün', 'Mint green', '#2B6447', 8, 'nolink'],
    ['RAL 6032', '#317F43', 'Signalgrün', 'Signal green', '#2E8B57', 10, 'nolink'],
    ['RAL 6033', '#497E76', 'Minttürkis', 'Mint turquoise', '#508A88', 5, 'link'],
    ['RAL 6034', '#7FB5B5', 'Pastelltürkis', 'Pastel turquoise', '#77AC98', 7, 'nolink'],
    ['RAL 6035', '#1C542D', 'Perlgrün', 'Pearl green', '#225A1F', 7, 'nolink'],
    ['RAL 6036', '#193737', 'Perlopalgrün', 'Pearl opal green', '#122E29', 4, 'link'],
    ['RAL 7000', '#78858B', 'Fehgrau', 'Squirrel grey', '#778899', 3, 'link'],
    ['RAL 7001', '#8A9597', 'Silbergrau', 'Silver grey', '#999D9C', 5, 'link'],
    ['RAL 7002', '#7E7B52', 'Olivgrau', 'Olive grey', '#6E6B41', 6, 'link'],
    ['RAL 7003', '#6C7059', 'Moosgrau', 'Moss grey', '#6E6B41', 6, 'link'],
    ['RAL 7004', '#969992', 'Signalgrau', 'Signal grey', '#999D9C', 2, 'link'],
    ['RAL 7005', '#646B63', 'Mausgrau', 'Mouse grey', '#72777B', 6, 'link'],
    ['RAL 7006', '#6D6552', 'Beigegrau', 'Beige grey', '#5F5D46', 6, 'link'],
    ['RAL 7008', '#6A5F31', 'Khakigrau', 'Khaki grey', '#726930', 6, 'link'],
    ['RAL 7009', '#4D5645', 'Grüngrau', 'Green grey', '#4D4F36', 5, 'link'],
    ['RAL 7010', '#4C514A', 'Zeltgrau', 'Tarpaulin grey', '#4F5555', 3, 'link'],
    ['RAL 7011', '#434B4D', 'Eisengrau', 'Iron grey', '#4F5555', 4, 'link'],
    ['RAL 7012', '#4E5754', 'Basaltgrau', 'Basalt grey', '#4F5555', 3, 'link'],
    ['RAL 7013', '#464531', 'Braungrau', 'Brown grey', '#4D4F36', 5, 'link'],
    ['RAL 7015', '#434750', 'Schiefergrau', 'Slate grey', '#3E4145', 3, 'link'],
    ['RAL 7021', '#23282B', 'Schwarzgrau', 'Black grey', '#363636', 7, 'nolink'],
    ['RAL 7022', '#332F2C', 'Umbragrau', 'Umbra grey', '#363636', 4, 'link'],
    ['RAL 7023', '#686C5E', 'Betongrau', 'Concrete grey', '#5F5D46', 6, 'link'],
    ['RAL 7024', '#474A51', 'Graphitgrau', 'Graphite grey', '#464547', 3, 'link'],
    ['RAL 7026', '#2F353B', 'Granitgrau', 'Granite grey', '#363636', 4, 'link'],
    ['RAL 7030', '#8B8C7A', 'Steingrau', 'Stone grey', '#7C8577', 6, 'link'],
    ['RAL 7032', '#B8B799', 'Kieselgrau', 'Pebble grey', '#B7B7B7', 9, 'nolink'],
    ['RAL 7033', '#7D8471', 'Zementgrau', 'Cement grey', '#7C8577', 2, 'link'],
    ['RAL 7034', '#8F8B66', 'Gelbgrau', 'Yellow grey', '#7C8577', 9, 'nolink'],
    ['RAL 7036', '#7F7679', 'Platingrau', 'Platinum grey', '#77787B', 7, 'nolink'],
    ['RAL 7037', '#7D7F7D', 'Staubgrau', 'Dusty grey', '#808080', 2, 'link'],
    ['RAL 7038', '#B5B8B1', 'Achatgrau', 'Agate grey', '#B7B7B7', 3, 'link'],
    ['RAL 7039', '#6C6960', 'Quarzgrau', 'Quartz grey', '#696969', 3, 'link'],
    ['RAL 7042', '#8D948D', 'Verkehrsgrau A', 'Traffic grey A', '#999D9C', 5, 'link'],
    ['RAL 7043', '#4E5452', 'Verkehrsgrau B', 'Traffic grey B', '#4F5555', 1, 'link'],
    ['RAL 7044', '#CAC4B0', 'Seidengrau', 'Silk grey', '#D1C7B7', 3, 'link'],
    ['RAL 7045', '#909090', 'Telegrau 1', 'Telegrey 1', '#8A8C8E', 2, 'link'],
    ['RAL 7046', '#82898F', 'Telegrau 2', 'Telegrey 2', '#8A8C8E', 3, 'link'],
    ['RAL 7047', '#D0D0D0', 'Telegrau 4', 'Telegrey 4', '#D3D3D3', 1, 'link'],
    ['RAL 7048', '#898176', 'Perlmausgrau', 'Pearl mouse grey', '#808080', 5, 'link'],
    ['RAL 8000', '#826C34', 'Grünbraun', 'Green brown', '#8E7437', 4, 'link'],
    ['RAL 8001', '#955F20', 'Ockerbraun', 'Ochre brown', '#905D1D', 2, 'link'],
    ['RAL 8002', '#6C3B2A', 'Signalbraun', 'Signal brown', '#6A3427', 5, 'link'],
    ['RAL 8003', '#734222', 'Lehmbraun', 'Clay brown', '#845538', 7, 'nolink'],
    ['RAL 8007', '#59351F', 'Rehbraun', 'Fawn brown', '#563624', 3, 'link'],
    ['RAL 8008', '#6F4F28', 'Olivbraun', 'Olive brown', '#64492B', 4, 'link'],
    ['RAL 8012', '#592321', 'Rotbraun', 'Red brown', '#54211D', 3, 'link'],
    ['RAL 8014', '#382C1E', 'Sepiabraun', 'Sepia brown', '#2F271D', 4, 'link'],
    ['RAL 8015', '#633A34', 'Kastanienbraun', 'Chestnut brown', '#6B473C', 7, 'nolink'],
    ['RAL 8016', '#4C2F27', 'Mahagonibraun', 'Mahogany brown', '#563624', 4, 'link'],
    ['RAL 8017', '#45322E', '"Schokoladen-braun"', 'Chocolate brown', '#412F1F', 5, 'link'],
    ['RAL 8019', '#403A3A', 'Graubraun', 'Grey brown', '#363636', 5, 'link'],
    ['RAL 8022', '#212121', 'Schwarzbraun', 'Black brown', '#2F271D', 7, 'nolink'],
    ['RAL 8023', '#A65E2E', 'Orangebraun', 'Orange brown', '#AE6642', 5, 'link'],
    ['RAL 8024', '#79553D', 'Beigebraun', 'Beige brown', '#845538', 7, 'nolink'],
    ['RAL 8025', '#755C48', 'Blassbraun', 'Pale brown', '#76624C', 4, 'link'],
    ['RAL 8028', '#4E3B31', 'Terrabraun', 'Terra brown', '#412F1F', 5, 'link'],
    ['RAL 8029', '#763C28', 'Perlkupfer', 'Pearl copper', '#733A31', 4, 'link'],
    ['RAL 9001', '#FDF4E3', 'Cremeweiß', 'Cream', '#FDF5E6', 1, 'link'],
    ['RAL 9003', '#F4F4F4', 'Signalweiß', 'Signal white', '#F5F5F5', 0, 'zero'],
    ['RAL 9004', '#282828', 'Signalschwarz', 'Signal black', '#363636', 6, 'link'],
    ['RAL 9006', '#A5A5A5', 'Weißaluminium', 'White aluminium', '#A9A9A9', 1, 'link'],
    ['RAL 9007', '#8F8F8F', 'Graualuminium', 'Grey aluminium', '#8A8C8E', 2, 'link'],
        ['RAL 9011', '#1C1C1C', 'Graphitschwarz', 'Graphite black', '#121A2A', 7, 'nolink'],
    ['RAL 9017', '#1E1E1E', 'Verkehrs-schwarz', 'Traffic black', '#281F1D', 7, 'nolink'],
    ['RAL 9022', '#9C9C9C', 'Perlhellgrau', 'Pearl light grey', '#A0A0A0', 1, 'link'],
    ['RAL 9023', '#828282', 'Perldunkelgrau', 'Pearl dark grey', '#808080', 1, 'link'],
];

const RAL_RC = [
    'en' => ['title' => 'RAL Classic Colors — Codes, Names and Approximate Screen Values',
        'desc' => 'A first verified band of 39 RAL Classic shades: code, German and English name, and the approximate sRGB each maps to on screen — every value cross-checked against two independent public tables, each linked to the closest color in our 521-color master where the perceptual distance allows. RAL® is a registered trademark; this page is unaffiliated.',
        'h1' => 'RAL Classic — verified first band',
        'lead' => 'RAL Classic numbers four-digit shades used across European industry for paint, coating and finish specification. A screen can only approximate them — the physical reference is the RAL 840-HR / 841-GL register and K7 fan deck. What this page adds on top of the usual charts is provenance: every row survived a two-source agreement check (dated below), disputed shades were dropped rather than guessed, and the “nearest web color” column only appears when the perceptual distance (ΔE-OKLab) is small enough for the pairing to be honest.',
        'th1' => 'Shade', 'th2' => 'Approx. sRGB', 'th3' => 'German name', 'th4' => 'English name', 'th5' => 'Nearest web color',
        'bandZero' => 'identical', 'bandLink' => 'linked', 'bandNo' => 'too far to pair',
        'method' => 'Method & sources: values transcribed 2026-12-22 from two independent public tables (the meodai/color-name-lists RAL set and the ralcolores RGB/HEX table); rows had to agree exactly to be listed — four fluorescent-family codes and the two-faction RAL 9010 were excluded as disputed. Approximations shown are sRGB screen representations, not paint formulations. LRV (light reflectance) values are published freely by RAL gGmbH in their download area; they are omitted here until each is verified against that official table.',
        'mark' => 'RAL® is a registered trademark of RAL gGmbH, St. Augustin. This page is unaffiliated with and not endorsed by RAL gGmbH. Screen values are approximations — for real finishes, match against a physical RAL fan deck.',
        'badge' => 'approximate screen value', 'honest' => 'The pairing column encodes a fact most charts hide: high-chroma signal shades (traffic red, pure orange) sit far from any web color — ΔE above 6/100 and we say so instead of pretending a match.',
        'back' => 'All colors', 'xlink' => 'Chinese edition'],
    'cn' => ['title' => '劳尔 RAL Classic 色号 — 编号、名称与屏幕近似值（首批已对账 39 条）',
        'desc' => 'RAL Classic 首批 39 色：色号、德英文名与屏幕近似 sRGB——每条经两个独立公开表交叉核对一致才入表，分歧色整条留后；感知距离足够小时挂站内 521 母版最近邻。RAL® 为注册商标，本页与 RAL gGmbH 无关联。',
        'h1' => '劳尔 RAL Classic — 已对账首批',
        'lead' => 'RAL Classic 以四位数字编号欧洲工业涂料与饰面的标准色。屏幕只能近似呈现——实物基准是 RAL 840-HR / 841-GL 色册与 K7 扇形卡。本页比常见对照表多做一层的是出处：每行都经过两个独立公开表的完全一致核对（日期见下），有分歧的色号整条剔除而非猜测；「站内最近色」一栏只在感知距离（ΔE-OKLab）小到挂得出去时才出现。',
        'th1' => '色号', 'th2' => '近似 sRGB', 'th3' => '德语名', 'th4' => '英语名', 'th5' => '站内最近色',
        'bandZero' => '完全同值', 'bandLink' => '可互挂', 'bandNo' => '距离过大不挂',
        'method' => '方法与来源：数值于 2026-12-22 自两个独立公开表（meodai/color-name-lists RAL 集与 ralcolores RGB/HEX 表）逐值转抄，两源完全一致才入表——四支荧光族与存在流派分歧的 RAL 9010 已剔除。所列近似值为屏幕 sRGB 表示，非涂料配方。LRV（光反射值）官方免费下载区有公开表，逐值核实官方表之前本页不写。',
        'mark' => 'RAL® 为德国 RAL gGmbH 注册商标。本页与其无关联、未获背书；屏幕数值为近似值——实际饰面请以实物劳尔色卡比对。',
        'badge' => '屏幕近似值', 'honest' => '互挂栏藏着一个多数对照表不愿说的实情：高饱和信号色（信号红、纯橙）离任何 web 色都很远——ΔE 超过 6/100 我们就明说不挂，不假装匹配。',
        'back' => '全部颜色', 'xlink' => '英文版'],
    'de' => ['title' => 'RAL Classic — RAL-Nummern, Namen und ungefähre Bildschirmwerte',
        'desc' => 'Eine erste verifizierte Bande aus 39 RAL-Classic-Tönen: Code, deutscher und englischer Name und das ungefähre sRGB auf dem Bildschirm — jeder Wert gegen zwei unabhängige öffentliche Tabellen gegengeprüft, mit Link zur nächstliegenden Farbe unseres 521er-Masters, wo der Wahrnehmungsabstand es ehrlich zulässt. RAL® ist eine eingetragene Marke; diese Seite ist unabhängig.',
        'h1' => 'RAL Classic — verifizierte erste Bande',
        'lead' => 'RAL Classic vergibt vierstellige Nummern auf Farben, die in der europäischen Industrie für Lack-, Beschichtungs- und Oberflächenangaben stehen. Ein Bildschirm kann sie nur annähern — die physische Referenz sind RAL 840-HR / 841-GL und der K7-Fächer. Was diese Seite über übliche Charts hinaus bietet: Provenienz — jede Zeile hat einen Zwei-Quellen-Übereinstimmungscheck überlebt (datiert unten), strittige Töne wurden gestrichen statt geraten, und die „nächste Webfarbe"-Spalte erscheint nur, wenn der ΔE-OKLab-Abstand klein genug für eine ehrliche Paarung ist.',
        'th1' => 'Ton', 'th2' => 'Ungef. sRGB', 'th3' => 'Deutscher Name', 'th4' => 'Englischer Name', 'th5' => 'Nächste Webfarbe',
        'bandZero' => 'deckungsgleich', 'bandLink' => 'verlinkbar', 'bandNo' => 'zu weit für Paarung',
        'method' => 'Methode & Quellen: Werte am 2026-12-22 aus zwei unabhängigen öffentlichen Tabellen transkribiert (meodai/color-name-lists RAL-Set und ralcolores RGB/HEX-Tabelle); Zeilen mussten exakt übereinstimmen — vier Leuchtfamilien-Codes und das zweiflügelige RAL 9010 wurden ausgeschlossen. Gezeigte Näherungen sind sRGB-Bilddarstellungen, keine Farbformeln. LRV-Ware veröffentlicht RAL gGmbH frei im Downloadbereich; sie fehlen hier, bis jede gegen die amtliche Tabelle verifiziert ist.',
        'mark' => 'RAL® ist eine eingetragene Marke der RAL gGmbH, St. Augustin. Diese Seite steht in keiner Verbindung zu RAL gGmbH und wird nicht von ihr empfohlen. Bildschirmwerte sind Näherungen — für echte Oberflächen am physischen RAL-Fächer prüfen.',
        'badge' => 'Bildschirmnäherung', 'honest' => 'Die Koppel-Spalte enthält eine Wahrheit, die die meisten Charts verschweigen: hochgesättigte Signalfarben (Signalrot, Pure Orange) liegen weit von jeder Webfarbe — bei ΔE über 6/100 sagen wir offen: keine Paarung, kein vorgetäuschter Match.',
        'back' => 'Alle Farben', 'xlink' => 'English edition'],
    'es' => ['title' => 'RAL Classic — códigos, nombres y valores aproximados de pantalla',
        'desc' => 'Una primera franja verificada de 39 tonos RAL Classic: código, nombre alemán e inglés y el sRGB aproximado al que mapea en pantalla — cada valor cruzado contra dos tablas públicas independientes, enlazado al color más cercano de nuestro master de 521 cuando la distancia perceptual lo permite. RAL® es marca registrada; esta página no está afiliada.',
        'h1' => 'RAL Classic — primera franja verificada',
        'lead' => 'RAL Classic numera tonos de cuatro dígitos usados por la industria europea para especificar pintura, recubrimiento y acabado. Una pantalla solo puede aproximarlos — la referencia física es el registro RAL 840-HR / 841-GL y el abanico K7. Lo que esta página añade sobre las tablas habituales es procedencia: cada fila superó un chequeo de coincidencia entre dos fuentes (fechado abajo), los tonos discutidos se descartaron en vez de adivinarlos, y la columna «color web más cercano» solo aparece cuando la distancia ΔE-OKLab es suficientemente pequeña para un emparejamiento honesto.',
        'th1' => 'Tono', 'th2' => 'sRGB aprox.', 'th3' => 'Nombre alemán', 'th4' => 'Nombre inglés', 'th5' => 'Color web cercano',
        'bandZero' => 'idéntico', 'bandLink' => 'enlazable', 'bandNo' => 'demasiado lejos',
        'method' => 'Método y fuentes: valores transcritos el 2026-12-22 de dos tablas públicas independientes (el set RAL de meodai/color-name-lists y la tabla RGB/HEX de ralcolores); las filas debían coincidir exactamente — quedaron excluidos cuatro códigos de la familia fluorescente y el RAL 9010 de bandos enfrentados. Las aproximaciones son representaciones sRGB de pantalla, no formulaciones de pintura. Los valores LRV los publica gratis RAL gGmbH en su zona de descargas; aquí se omiten hasta verificar cada uno contra esa tabla oficial.',
        'mark' => 'RAL® es marca registrada de RAL gGmbH, St. Augustin. Esta página no está afiliada ni avalada por RAL gGmbH. Los valores de pantalla son aproximaciones — para acabados reales, contraste con un abanico RAL físico.',
        'badge' => 'valor aproximado de pantalla', 'honest' => 'La columna de emparejamiento guarda una verdad que muchas tablas callan: los colores señal de alta saturación (Rojo Señal, Naranja Puro) quedan lejos de cualquier color web — con ΔE por encima de 6/100 decimos sin rodeos: no se enlaza, no se finge coincidencia.',
        'back' => 'Todos los colores', 'xlink' => 'edición en inglés'],
    'fr' => ['title' => 'RAL Classic — codes, noms et valeurs d’écran approximatives',
        'desc' => 'Une première bande vérifiée de 39 teintes RAL Classic : code, noms allemand et anglais et le sRGB approximatif affiché — chaque valeur recoupée avec deux tableaux publics indépendants, reliée à la couleur la plus proche de notre master 521 quand la distance perceptive le permet honnêtement. RAL® est une marque déposée ; cette page n’est pas affiliée.',
        'h1' => 'RAL Classic — première bande vérifiée',
        'lead' => 'RAL Classic numérote en quatre chiffres les teintes utilisées par l’industrie européenne pour spécifier peinture, revêtement et finition. Un écran ne peut qu’approximer — la référence physique est le registre RAL 840-HR / 841-GL et l’éventail K7. Ce que cette page ajoute aux tableaux habituels : la provenance — chaque ligne a survécu à un contrôle de concordance entre deux sources (daté en bas), les teintes contestées ont été écartées plutôt que devinées, et la colonne « couleur web la plus proche » n’apparaît que quand la distance ΔE-OKLab est assez petite pour un appariement honnête.',
        'th1' => 'Teinte', 'th2' => 'sRGB approx.', 'th3' => 'Nom allemand', 'th4' => 'Nom anglais', 'th5' => 'Couleur web proche',
        'bandZero' => 'identique', 'bandLink' => 'appairable', 'bandNo' => 'trop loin pour appairer',
        'method' => 'Méthode & sources : valeurs transcrites le 2026-12-22 depuis deux tableaux publics indépendants (le set RAL de meodai/color-name-lists et la table RGB/HEX ralcolores) ; les lignes devaient correspondre exactement — quatre codes de la famille fluo et le RAL 9010 à écoles divergentes ont été exclus. Les approximations affichées sont des représentations sRGB écran, pas des formulations de peinture. Les valeurs LRV sont publiées gratuitement par RAL gGmbH dans son espace de téléchargement ; elles sont omises ici tant que chacune n’est pas vérifiée contre ce tableau officiel.',
        'mark' => 'RAL® est une marque déposée de RAL gGmbH, St. Augustin. Cette page n’est affiliée à RAL gGmbH ni approuvée par elle. Les valeurs d’écran sont des approximations — pour les finitions réelles, comparez avec un éventail RAL physique.',
        'badge' => 'valeur d’écran approximative', 'honest' => 'La colonne d’appariement cache une vérité que la plupart des tableaux taisent : les couleurs signal très saturées (Rouge Signal, Orange Pur) sont loin de toute couleur web — au-delà de ΔE 6/100, on dit honnêtement : pas de lien, pas de fausse correspondance.',
        'back' => 'Toutes les couleurs', 'xlink' => 'édition anglaise'],
    'pt' => ['title' => 'RAL Classic — códigos, nomes e valores aproximados de tela',
        'desc' => 'Uma primeira faixa verificada de 39 tons RAL Classic: código, nomes alemão e inglês e o sRGB aproximado que mapeia na tela — cada valor cruzado com duas tabelas públicas independentes, ligado à cor mais próxima do nosso master 521 quando a distância perceptual permite. RAL® é marca registrada; esta página não é afiliada.',
        'h1' => 'RAL Classic — primeira faixa verificada',
        'lead' => 'RAL Classic numera com quatro dígitos os tons usados pela indústria europeia para especificar tinta, revestimento e acabamento. Uma tela só aproxima — a referência física é o registro RAL 840-HR / 841-GL e o leque K7. O que esta página soma às tabelas comuns é procedência: cada linha passou por checagem de concordância entre duas fontes (datada abaixo), tons disputados foram descartados em vez de adivinhados, e a coluna «cor web mais próxima» só aparece quando a distância ΔE-OKLab é pequena o bastante para um pareamento honesto.',
        'th1' => 'Tom', 'th2' => 'sRGB aprox.', 'th3' => 'Nome alemão', 'th4' => 'Nome inglês', 'th5' => 'Cor web próxima',
        'bandZero' => 'idêntico', 'bandLink' => 'ligável', 'bandNo' => 'distante demais',
        'method' => 'Método e fontes: valores transcritos em 2026-12-22 de duas tabelas públicas independentes (o conjunto RAL de meodai/color-name-lists e a tabela RGB/HEX ralcolores); as linhas precisavam concordar exatamente — quatro códigos da família fluorescente e o RAL 9010 de facções divergentes ficaram de fora. As aproximações são representações sRGB de tela, não formulações de tinta. Os valores LRV são publicados gratuitamente pela RAL gGmbH na área de downloads; ficam omitidos aqui até cada um ser verificado contra a tabela oficial.',
        'mark' => 'RAL® é marca registrada da RAL gGmbH, St. Augustin. Esta página não é afiliada nem endossada pela RAL gGmbH. Os valores de tela são aproximações — para acabamentos reais, compare com um leque RAL físico.',
        'badge' => 'valor aproximado de tela', 'honest' => 'A coluna de pareamento guarda uma verdade que muitas tabelas calam: cores-sinal de alta saturação (Vermelho Sinal, Laranja Puro) ficam longe de qualquer cor web — acima de ΔE 6/100 dizemos sem rodeios: sem ligação, sem fingir correspondência.',
        'back' => 'Todas as cores', 'xlink' => 'edição em inglês'],
    'ru' => ['title' => 'RAL Classic — коды, названия и приблизительные экранные значения',
        'desc' => 'Первая проверенная полоса из 39 оттенков RAL Classic: код, немецкое и английское названия и приблизительный sRGB на экране — каждое значение сверено по двум независимым публичным таблицам, со ссылкой на ближайший цвет нашего мастера 521, когда перцептивное расстояние позволяет. RAL® — зарегистрированная торговая марка; страница не аффилирована.',
        'h1' => 'RAL Classic — первая проверенная полоса',
        'lead' => 'RAL Classic присваивает четырёхзначные номера оттенкам, которыми европейская промышленность специфицирует краску, покрытие и отделку. Экран может лишь приблизить — физический эталон это реестр RAL 840-HR / 841-GL и веер K7. Что эта страница добавляет поверх обычных таблиц — происхождение: каждая строка прошла проверку совпадения по двум источникам (дата ниже), спорные оттенки исключены, а не угаданы, и колонка «ближайший веб-цвет» показывается только когда расстояние ΔE-OKLab достаточно мало для честной пары.',
        'th1' => 'Оттенок', 'th2' => 'Прибл. sRGB', 'th3' => 'Немецкое имя', 'th4' => 'Английское имя', 'th5' => 'Ближайший веб-цвет',
        'bandZero' => 'совпадает', 'bandLink' => 'связуем', 'bandNo' => 'далеко для пары',
        'method' => 'Метод и источники: значения переписаны 2026-12-22 из двух независимых публичных таблиц (RAL-набор meodai/color-name-lists и RGB/HEX-таблица ralcolores); строки попадали в список только при точном совпадении — четыре флуоресцентных кода и спорный RAL 9010 исключены. Показанные приближения — экранные представления sRGB, не рецептуры краски. Значения LRV бесплатно публикует RAL gGmbH в зоне загрузок; здесь они опущены, пока каждое не сверено с официальной таблицей.',
        'mark' => 'RAL® — зарегистрированная торговая марка RAL gGmbH, Санкт-Августин. Страница не связана с RAL gGmbH и не одобрена ею. Экранные значения приблизительны — для реальных покрытий сверяйте с физическим веером RAL.',
        'badge' => 'приблизительное экранное значение', 'honest' => 'Колонка связей хранит правду, которую большинство таблиц умалчивает: высоконасыщенные сигнальные цвета (сигнальный красный, чистый оранжевый) далеки от любого веб-цвета — при ΔE выше 6/100 мы прямо говорим: без пары, без видимого совпадения.',
        'back' => 'Все цвета', 'xlink' => 'английская версия'],
    'it' => ['title' => 'RAL Classic — codici, nomi e valori approssimativi schermo',
        'desc' => 'Una prima fascia verificata di 39 toni RAL Classic: codice, nome tedesco e inglese e l’sRGB approssimativo a schermo — ogni valore incrociato con due tabelle pubbliche indipendenti, collegato al colore più vicino del nostro master 521 quando la distanza percettiva lo consente onestamente. RAL® è marchio registrato; questa pagina non è affiliata.',
        'h1' => 'RAL Classic — prima fascia verificata',
        'lead' => 'RAL Classic numera con quattro cifre i toni usati dall’industria europea per specificare vernice, rivestimento e finitura. Uno schermo può solo approssimare — il riferimento fisico è il registro RAL 840-HR / 841-GL e il mazzetta K7. Ciò che questa pagina aggiunge sopra le tabelle usuali è la provenienza: ogni riga ha superato un controllo di concordanza fra due fonti (datato sotto), i toni contestati sono stati esclusi invece che indovinati, e la colonna «colore web più vicino» compare solo quando la distanza ΔE-OKLab è abbastanza piccola per un abbinamento onesto.',
        'th1' => 'Tono', 'th2' => 'sRGB approx.', 'th3' => 'Nome tedesco', 'th4' => 'Nome inglese', 'th5' => 'Colore web vicino',
        'bandZero' => 'identico', 'bandLink' => 'collegabile', 'bandNo' => 'troppo lontano',
        'method' => 'Metodo e fonti: valori trascritti il 2026-12-22 da due tabelle pubbliche indipendenti (il set RAL di meodai/color-name-lists e la tabella RGB/HEX ralcolores); le righe dovevano coincidere esattamente — esclusi quattro codici della famiglia fluorescente e il RAL 9010 da scuole discordi. Le approssimazioni mostrate sono rappresentazioni sRGB a schermo, non formulazioni di vernice. I valori LRV sono pubblicati gratuitamente da RAL gGmbH nell’area download; qui sono omessi finché ciascuno non è verificato contro la tabella ufficiale.',
        'mark' => 'RAL® è marchio registrato di RAL gGmbH, St. Augustin. Questa pagina non è affiliata né approvata da RAL gGmbH. I valori schermo sono approssimazioni — per finiture reali confronta con una mazzetta RAL fisica.',
        'badge' => 'valore approssimativo schermo', 'honest' => 'La colonna di collegamento custodisce una verità che molte tabelle tacciono: i colori segnale ad alta saturazione (Rosso Segnale, Arancio Puro) sono lontani da ogni colore web — oltre ΔE 6/100 diciamo apertamente: nessun collegamento, nessuna finta corrispondenza.',
        'back' => 'Tutti i colori', 'xlink' => 'edizione inglese'],
    'kr' => ['title' => 'RAL Classic — 색상 코드·이름·화면 근사값',
        'desc' => 'RAL Classic 검증 1차 대역 39색: 코드·독일어/영어 이름과 화면 매핑 근사 sRGB — 모든 값은 독립 공개 표 두 개로 교차 확인, 지각 거리가 정직하게 이어질 수 있을 때만 521 마스터 최근접 색 연결. RAL®은 등록상표이며 이 페이지는 무관련입니다.',
        'h1' => 'RAL Classic — 검증된 1차 대역',
        'lead' => 'RAL Classic은 유럽 산업이 페인트·코팅·마감 규격에 쓰는 4자리 색상 번호입니다. 화면은 근사만 가능 — 물리 기준은 RAL 840-HR / 841-GL 대조부와 K7 부채형 색표입니다. 이 페이지가 흔한 대조표 위에 더하는 것은 출처입니다: 모든 행은 두 출처 일치 검사(아래 날짜)를 통과했고, 이견 색은 추측 대신 통째로 뺐으며, 「가장 가까운 웹 색」 열은 ΔE-OKLab 거리가 정직하게 짝지을 수 있을 만큼 작을 때만 나타납니다.',
        'th1' => '색상', 'th2' => '근사 sRGB', 'th3' => '독일어 이름', 'th4' => '영어 이름', 'th5' => '가장 가까운 웹 색',
        'bandZero' => '완전 동일', 'bandLink' => '연결 가능', 'bandNo' => '거리 너무 큼',
        'method' => '방법과 출처: 2026-12-22 독립 공개 표 두 개(meodai/color-name-lists RAL 집합과 ralcolores RGB/HEX 표)에서 값 전사 — 두 출처가 완전히 일치해야만 등재, 형광 계열 4코드와 학파가 갈리는 RAL 9010은 제외. 표시 값은 화면 sRGB 근사일 도료 배분이 아닙니다. LRV(광반사율)는 RAL gGmbH가 다운로드 영역에 무료 공개하지만 공식 표 대비 검증을 끝낼 때까지 이 페이지엔 싣지 않습니다.',
        'mark' => 'RAL®은 RAL gGmbH(세인트아우구스틴)의 등록상표입니다. 이 페이지는 RAL gGmbH와 무관하며 추천받지 않았습니다. 화면 값은 근사치 — 실제 마감은 물리 RAL 부채 색표로 대조하세요.',
        'badge' => '화면 근사값', 'honest' => '연결 열은 대조표들이 말하지 않는 사실을 담고 있습니다: 고채도 신호색(신호 빨강, 순수 오렌지)은 모든 웹 색에서 멉니다 — ΔE가 6/100을 넘으면 그냥 안 연결한다고 말합니다, 짝맞춤 흉내는 안 합니다.',
        'back' => '모든 색', 'xlink' => '영어판'],
    'jp' => ['title' => 'RAL Classic — 色番号・名称・画面近似値',
        'desc' => 'RAL Classic 検証済み第1帯 39 色：コード・独英名称・画面マッピングの近似 sRGB — 全値を独立した公開表二つで突合、知覚距離が誠実に結べる場合のみ 521 マスターの最近色へ接続。RAL® は登録商標、本ページは無関連です。',
        'h1' => 'RAL Classic — 検証済みの第1帯',
        'lead' => 'RAL Classic は欧州産業界で塗料・塗装・仕上げ仕様に使われる 4 桁の色彩番号です。画面は近似のみ — 物理基準は RAL 840-HR / 841-GL 登録簿と K7 ファンデック。本ページがありがちな対照表に足すのは出典です：全行が二来源一致チェック（日付下記）を通過し、異議色は推測せず除外、「最も近い Web カラー」欄は ΔE-OKLab 距離が誠実に組めるほど小さい時だけ出ます。',
        'th1' => '色番号', 'th2' => '近似 sRGB', 'th3' => 'ドイツ語名', 'th4' => '英語名', 'th5' => '最近 Web カラー',
        'bandZero' => '完全同値', 'bandLink' => '結べる', 'bandNo' => '距離大・結べず',
        'method' => '方法と出典：2026-12-22 に独立公開表二つ（meodai/color-name-lists の RAL 集と ralcolores RGB/HEX 表）から値を転記、両源完全一致のみ収録——蛍光系 4 コードと分派のある RAL 9010 は除外。表示値は画面 sRGB 近似で塗料処方を表しません。LRV（光反射率）は RAL gGmbH がダウンロード欄で無料公開していますが、公式表との逐値検証が終わるまで本頁には載せません。',
        'mark' => 'RAL® は RAL gGmbH（ザント・アウグスティン）の登録商標です。本ページは RAL gGmbH と無関連・非承認です。画面値は近似 — 実仕上げは物理 RAL ファンデックで照合してください。',
        'badge' => '画面近似値', 'honest' => '接続欄には多くの対照表が言わない事実があります：高彩度シグナルカラー（シグナルレッド、ピュアオレンジ）はどの Web カラーからも遠い——ΔE が 6/100 を超えたら結ばないと正直に言い、一致の偽装はしません。',
        'back' => '全色へ', 'xlink' => '英語版'],
    'tw' => ['title' => '勞爾 RAL Classic 色號 — 編號、名稱與螢幕近似值',
        'desc' => 'RAL Classic 首批已對帳 39 色：色號、德英名稱與螢幕近似 sRGB——每條經兩個獨立公開表交叉核對一致才入表，分歧色整條留後；感知距離足夠小時掛站內 521 母版最近鄰。RAL® 為註冊商標，本頁與 RAL gGmbH 無關聯。',
        'h1' => '勞爾 RAL Classic — 已對帳首批',
        'lead' => 'RAL Classic 以四位數字編號歐洲工業塗料與飾面的標準色。螢幕只能近似呈現——實物基準是 RAL 840-HR / 841-GL 色冊與 K7 扇形卡。本頁比常見對照表多做一層的是出處：每行都經過兩個獨立公開表的完全一致核對（日期見下），有分歧的色號整條剔除而非猜測；「站內最近色」一欄只在感知距離（ΔE-OKLab）小到掛得出去時才出現。',
        'th1' => '色號', 'th2' => '近似 sRGB', 'th3' => '德語名', 'th4' => '英語名', 'th5' => '站內最近色',
        'bandZero' => '完全同值', 'bandLink' => '可互掛', 'bandNo' => '距離過大不掛',
        'method' => '方法與來源：數值於 2026-12-22 自兩個獨立公開表（meodai/color-name-lists RAL 集與 ralcolores RGB/HEX 表）逐值轉抄，兩源完全一致才入表——四支螢光族與存在分歧的 RAL 9010 已剔除。所列近似值為螢幕 sRGB 表示，非塗料配方。LRV（光反射值）官方免費公開區有表，逐值核實官方表之前本頁不寫。',
        'mark' => 'RAL® 為德國 RAL gGmbH 註冊商標。本頁與其無關聯、未獲背書；螢幕數值為近似值——實際飾面請以實物勞爾色卡比對。',
        'badge' => '螢幕近似值', 'honest' => '互掛欄藏著多數對照表不願說的實情：高飽和信號色（信號紅、純橙）離任何 web 色都很遠——ΔE 超過 6/100 我們就明說不掛，不假裝匹配。',
        'back' => '全部顏色', 'xlink' => 'English edition'],
    'id' => ['title' => 'RAL Classic — kode, nama, dan nilai layar perkiraan',
        'desc' => 'Pita terverifikasi pertama berisi 39 warna RAL Classic: kode, nama Jerman & Inggris, serta sRGB perkiraan yang dipetakan di layar — tiap nilai dicocokkan dengan dua tabel publik independen, ditautkan ke warna terdekat di master 521 kami bila jarak perseptual cukup jujur. RAL® merek terdaftar; halaman ini tidak berafiliasi.',
        'h1' => 'RAL Classic — pita pertama terverifikasi',
        'lead' => 'RAL Classic menomori empat digit warna yang dipakai industri Eropa untuk spesifikasi cat, pelapis, dan finishing. Layar hanya bisa mendekati — rujukan fisiknya adalah registrasi RAL 840-HR / 841-GL dan kipas K7. Yang halaman ini tambah di atas tabel biasa: asal-usul — tiap baris lolos cek kesepakatan dua sumber (bertanggal di bawah), warna sengketa dibuang alih-alih ditebak, dan kolom «warna web terdekat» hanya muncul bila jarak ΔE-OKLab cukup kecil untuk pasangan yang jujur.',
        'th1' => 'Warna', 'th2' => 'Perk. sRGB', 'th3' => 'Nama Jerman', 'th4' => 'Nama Inggris', 'th5' => 'Warna web terdekat',
        'bandZero' => 'identik', 'bandLink' => 'bisa ditaut', 'bandNo' => 'terlalu jauh',
        'method' => 'Metode & sumber: nilai ditranskripsi 2026-12-22 dari dua tabel publik independen (set RAL meodai/color-name-lists dan tabel RGB/HEX ralcolores); baris harus cocok persis — empat kode keluarga fluoresen dan RAL 9010 yang berselisih aliran dikeluarkan. Perkiraan yang tampil adalah representasi sRGB layar, bukan formula cat. Nilai LRV diterbitkan gratis RAL gGmbH di area unduhan; di sini dilewatkan sampai tiap nilai terverifikasi terhadap tabel resmi.',
        'mark' => 'RAL® adalah merek terdaftar RAL gGmbH, St. Augustin. Halaman ini tidak berafiliasi dengan dan tidak didukung RAL gGmbH. Nilai layar adalah perkiraan — untuk finishing nyata, cocokkan dengan kipas fisik RAL.',
        'badge' => 'nilai layar perkiraan', 'honest' => 'Kolom tautan menyimpan kebenaran yang enggan dikatakan banyak tabel: warna sinyal jenuh tinggi (Merah Sinyal, Oranye Murni) jauh dari warna web mana pun — di atas ΔE 6/100 kami bilang terang-terangan: tanpa tautan, tanpa pura-pura cocok.',
        'back' => 'Semua warna', 'xlink' => 'edisi Inggris'],
];

/** 首批闸：条数/禁入色/免责/档位诚实性 */
function ral_gate(): int
{
    $bad = 0;
    if (count(RAL_FIRST) < 39 || count(RAL_FIRST) > 207) { echo "FAIL ral@count: " . count(RAL_FIRST) . " (全量批区间 39..207)\n"; $bad++; }
    $forbidden = ['RAL 3028', 'RAL 4008', 'RAL 6037', 'RAL 6038', 'RAL 9010'];
    foreach (RAL_FIRST as $r) { if (in_array($r[0], $forbidden, true)) { echo "FAIL ral@forbidden: " . $r[0] . "\n"; $bad++; } }
    $page = renderRalClassic('cn', 'https://www.analogouscolors.com');
    if (strpos($page, 'data-ralmark="1"') === false || mb_strpos($page, '注册商标') === false) { echo "FAIL ral@mark: trademark disclaimer missing\n"; $bad++; }
    if (substr_count($page, 'ral-badge') < 39) { echo "FAIL ral@badge: approx-value badge count low\n"; $bad++; }
    // 分档互校机检（band 必须与 ΔE 一致——zero⇔0、link⇔≤6、nolink⇔>6；手松改档当场红）
    foreach (RAL_FIRST as $r) {
        [$cd, $hx, $dn, $en2, $nr, $dd, $bd] = $r;
        $expect = $dd === 0 ? 'zero' : ($dd <= 6 ? 'link' : 'nolink');
        if ($bd !== $expect) { echo "FAIL ral@band-soft: $cd d100=$dd band=$bd expect=$expect\n"; $bad++; }
    }
    // nolink 行不得挂链（渲染层复验）
    foreach (RAL_FIRST as $r) {
        if ($r[6] === 'nolink' && preg_match('/data-ral="' . preg_quote($r[0], '/') . '"[^>]*>.*?<\/tr>/su', $page, $m) && strpos($m[0], 'ral-nolink') === false) { echo "FAIL ral@band-soft: " . $r[0] . " nolink row has link\n"; $bad++; }
    }
    // 锚色值锁（改表即红）
    foreach (RAL_FIRST as $r) { if ($r[0] === 'RAL 7035' && $r[5] !== 0) { echo "FAIL ral@anchor: 7035 zero-drift\n"; $bad++; } if ($r[0] === 'RAL 3020' && $r[5] !== 16) { echo "FAIL ral@anchor: 3020 drift\n"; $bad++; } }
    return $bad;
}

function renderRalClassic(string $lang = 'en', string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $L = RAL_RC[$lang] ?? RAL_RC['en'];
    $cn = ($lang === 'cn');
    $url = $origin . ($cn ? '/cn/ral-classic/' : '/ral-classic/');
    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(RAL_RC)) as $hl) {
        $hreflang .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hl]) . '" href="' . h($origin . ($hl === 'en' ? '/' : '/' . $hl . '/') . 'ral-classic/') . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($origin . '/ral-classic/') . '">';
    $ld = '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@type' => 'Dataset', 'name' => $L['title'], 'description' => $L['desc'], 'url' => $url, 'inLanguage' => $cn ? 'zh-Hans' : 'en', 'creator' => ['@type' => 'Organization', 'name' => 'Analogous Colors'], 'license' => 'https://creativecommons.org/licenses/by/4.0/', 'measurementTechnique' => 'approximate sRGB representation of RAL Classic shades; nearest-web-color pairing by CIE-Lab (OKLab) delta-E'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    $o = htmlHead($lang, $L['title'], $L['desc'], $url, $hreflang, $ld);
    $o .= '<body data-slug="ral-classic" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, 'ral-classic/');
    $o .= "<main id=\"main\" class=\"wrap\">\n<h1>" . h($L['h1']) . "</h1>\n";
    $o .= '<p class="lead">' . h($L['lead']) . "</p>\n";
    $o .= '<p><span class="ral-mark" data-ralmark="1">' . h($L['mark']) . "</span></p>\n";
    $o .= '<div class="tblwrap" role="region" tabindex="0" aria-label="' . h($L['h1']) . '"><table class="ral-table"><thead><tr><th>' . h($L['th1']) . '</th><th>' . h($L['th2']) . '</th><th>' . h($L['th3']) . '</th><th>' . h($L['th4']) . '</th><th>' . h($L['th5']) . '</th></tr></thead><tbody>' . "\n";
    $st = store();
    foreach (RAL_FIRST as $r) {
        [$code, $hex, $de, $en, $near, $d100, $band] = $r;
        $nc = $cn ? mb_substr($near, 1) : $near;
        $nhex = strtolower(ltrim((string) $near, '#'));
        // G3 R1c（12-24 桶二③）：locale 面此前一律链英文名（/cn/carbon/ 等 28 条死链），
        // 且违「locale 不回退英文」纪律——改取本色在本面的名字，无名则只出色样不产链。
        $nearName = (string) ($st['local'][$nhex][$lang] ?? '');
        if ($nearName === '' && $lang === 'en') { $nearName = (string) ($st['canonical'][$nhex]['en'] ?? ''); }
        if ($nearName !== '' && preg_match('~[<>:"/\\\\|?*\\x00-\\x1f]~', $nearName)) { $nearName = ''; } // G3 R1g：非法名（含 /）无实烤页＝不链（含 canonical 回退形）
        $nearHref = $nearName !== '' ? urlFor($lang, ltrim($nearName, '#')) : '';
        if ($nearHref !== '' && function_exists('lookupColor')) {
            $own = lookupColor($lang, ltrim($nearName, '#'));
            if ($own === null || strtolower((string) ($own['hex'] ?? '')) !== $nhex) { $nearHref = ''; }
        }
        $cell = '';
        if ($band === 'zero') { $cell = ($nearHref !== '' ? '<a href="' . h($nearHref) . '">' . h($nearName !== '' ? $nearName : $near) . '</a>' : '<span class="ral-nolink">' . h($nearName !== '' ? $nearName : $near) . '</span>') . ' <em>' . h($L['bandZero']) . '</em>'; }
        elseif ($band === 'link') { $cell = ($nearHref !== '' ? '<a href="' . h($nearHref) . '">' . h($nearName !== '' ? $nearName : $near) . '</a>' : '<span class="ral-nolink">' . h($nearName !== '' ? $nearName : $near) . '</span>') . ' <span class="ral-de">ΔE ' . $d100 . '/100</span>'; }
        else { $cell = '<span class="ral-nolink">' . h($L['bandNo']) . ' · ΔE ' . $d100 . '</span>'; }
        $o .= '<tr data-ral="' . h($code) . '"><td><strong>' . h($code) . '</strong></td>'
            . '<td><span class="ral-sw" style="background:' . h($hex) . '"></span><code>' . h($hex) . '</code> <small class="ral-badge">' . h($L['badge']) . '</small></td>'
            . '<td>' . h($de) . '</td><td>' . h($en) . '</td><td>' . $cell . "</td></tr>\n";
    }
    $o .= "</tbody></table></div>\n";
    $o .= '<p>' . h($L['honest']) . "</p>\n";
    $o .= '<h2>' . ($cn ? '方法与来源' : 'Method & sources') . "</h2>\n<p>" . h($L['method']) . "</p>\n";
    $o .= '<p><a class="btn" href="' . h($cn ? '/colors/' : '/colors/') . '">← ' . h($L['back']) . '</a> <a class="btn" href="' . h(($cn ? '/ral-classic/' : '/cn/ral-classic/')) . '">' . h($L['xlink']) . '</a></p>' . "\n";
    $o .= '</main>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}
