<?php

/**
 * source: Unicode TR 31
 *
 * @see https://www.unicode.org/reports/tr31/
 */

$tr31 = [

/* excluded scripts (TR31, table 4) */
    'excluded' => [
        'Aghb', /* Caucasian Albanian */
        'Ahom', /* Ahom */
        'Armi', /* Imperial Aramaic */
        'Avst', /* Avestan */
        'Bass', /* Bassa Vah */
        'Berf', /* Beria Erfe */
        'Bhks', /* Bhaiksuki */
        'Brah', /* Brahmi */
        'Bugi', /* Buginese */
        'Buhd', /* Buhid */
        'Cari', /* Carian */
        'Chrs', /* Chorasmian */
        'Copt', /* Coptic */
        'Cpmn', /* Cypro-Minoan */
        'Cprt', /* Cypriot */
        'Diak', /* Dives Akuru */
        'Dogr', /* Dogra */
        'Dsrt', /* Deseret */
        'Dupl', /* Duployan */
        'Egyp', /* Egyptian Hieroglyphs */
        'Elba', /* Elbasan */
        'Elym', /* Elymaic */
        'Gara', /* Garay */
        'Glag', /* Glagolitic */
        'Gong', /* Gunjala Gondi */
        'Gonm', /* Masaram Gondi */
        'Goth', /* Gothic */
        'Gran', /* Grantha */
        'Gukh', /* Gurung Khema */
        'Hano', /* Hanunoo */
        'Hatr', /* Hatran */
        'Hluw', /* Anatolian Hieroglyphs */
        'Hmng', /* Pahawh Hmong */
        'Hung', /* Old Hungarian */
        'Ital', /* Old Italic */
        'Jurc', /* Jurchen */
        'Kawi', /* Kawi */
        'Khar', /* Kharoshthi */
        'Khoj', /* Khojki */
        'Kits', /* Khitan Small Script */
        'Krai', /* Kirat Rai */
        'Kthi', /* Kaithi */
        'Lina', /* Linear A */
        'Linb', /* Linear B */
        'Lyci', /* Lycian */
        'Lydi', /* Lydian */
        'Maka', /* Makasar */
        'Mahj', /* Mahajani */
        'Mani', /* Manichaean */
        'Marc', /* Marchen */
        'Medf', /* Medefaidrin */
        'Mend', /* Mende Kikakui */
        'Merc', /* Meroitic Cursive */
        'Mero', /* Meroitic Hieroglyphs */
        'Modi', /* Modi */
        'Mong', /* Mongolian */
        'Mroo', /* Mro */
        'Mult', /* Multani */
        'Nagm', /* Nag Mundari */
        'Narb', /* Old North Arabian */
        'Nand', /* Nandinagari */
        'Nbat', /* Nabataean */
        'Nshu', /* Nushu */
        'Ogam', /* Ogham */
        'Onao', /* Ol Onal */
        'Orkh', /* Old Turkic */
        'Osma', /* Osmanya */
        'Ougr', /* Old Uyghur */
        'Palm', /* Palmyrene */
        'Pauc', /* Pau Cin Hau */
        'Pcun', /* Proto-Cuneiform */
        'Perm', /* Old Permic */
        'Phag', /* Phags-pa */
        'Phli', /* Inscriptional Pahlavi */
        'Phlp', /* Psalter Pahlavi */
        'Phnx', /* Phoenician */
        'Prti', /* Inscriptional Parthian */
        'Rjng', /* Rejang */
        'Runr', /* Runic */
        'Samr', /* Samaritan */
        'Sarb', /* Old South Arabian */
        'Seal', /* Seal */
        'Sgnw', /* SignWriting */
        'Shaw', /* Shavian */
        'Shrd', /* Sharada */
        'Sidd', /* Siddham */
        'Sidt', /* Sidetic */
        'Sind', /* Khudawadi */
        'Sora', /* Sora Sompeng */
        'Sogd', /* Sogdian */
        'Sogo', /* Old Sogdian */
        'Soyo', /* Soyombo */
        'Sunu', /* Sunuwar */
        'Tagb', /* Tagbanwa */
        'Takr', /* Takri */
        'Tang', /* Tangut */
        'Tayo', /* Tai Yo */
        'Tglg', /* Tagalog */
        'Tirh', /* Tirhuta */
        'Tnsa', /* Tangsa */
        'Todr', /* Todhri */
        'Tols', /* Tolong Siki */
        'Toto', /* Toto */
        'Tutg', /* Tulu-Tigalari */
        'Ugar', /* Ugaritic */
        'Vith', /* Vithkuqi */
        'Wara', /* Warang Citi */
        'Xpeo', /* Old Persian */
        'Xsux', /* Cuneiform */
        'Yezi', /* Yezidi */
        'Zanb', /* Zanabazar Square */
    ],

/* recommended scripts (TR31, table 5) */
    'recommended' => [
        'Zyyy', /* Common */
        'Zinh', /* Inherited */
        'Arab', /* Arabic */
        'Armn', /* Armenian */
        'Beng', /* Bengali */
        'Cyrl', /* Cyrillic */
        'Deva', /* Devanagari */
        'Ethi', /* Ethiopic */
        'Geor', /* Georgian */
        'Grek', /* Greek */
        'Gujr', /* Gujarati */
        'Guru', /* Gurmukhi */
        'Hang', /* Hangul */
        'Hani', /* Han */
        'Hebr', /* Hebrew */
        'Hira', /* Hiragana */
        'Kana', /* Katakana */
        'Knda', /* Kannada */
        'Khmr', /* Khmer */
        'Laoo', /* Lao */
        'Latn', /* Latin */
        'Mlym', /* Malayalam */
        'Mymr', /* Myanmar */
        'Orya', /* Oriya */
        'Sinh', /* Sinhala */
        'Taml', /* Tamil */
        'Telu', /* Telugu */
        'Thaa', /* Thaana */
        'Thai', /* Thai */
        'Tibt', /* Tibetan */
    ],

/* limited use scripts (TR 31, table 7) */
    'limited_use' => [
        'Adlm', /* Adlam */
        'Bali', /* Balinese */
        'Bamu', /* Bamum */
        'Batk', /* Batak */
        'Bopo', /* Bopomofo */
        'Cakm', /* Chakma */
        'Cans', /* Canadian Aboriginal Syllabics */
        'Cham', /* Cham */
        'Cher', /* Cherokee */
        'Hmnp', /* Nyiakeng Puachue Hmong */
        'Java', /* Javanese */
        'Kali', /* Kayah Li */
        'Lana', /* Tai Tham */
        'Lepc', /* Lepcha */
        'Limb', /* Limbu */
        'Lisu', /* Lisu */
        'Mand', /* Mandaic */
        'Mtei', /* Meetei Mayek */
        'Newa', /* Newa */
        'Nkoo', /* Nko */
        'Olck', /* Ol Chiki */
        'Osge', /* Osage */
        'Plrd', /* Miao */
        'Rohg', /* Hanifi Rohingya */
        'Saur', /* Saurashtra */
        'Sund', /* Sundanese */
        'Sylo', /* Syloti Nagri */
        'Syrc', /* Syriac */
        'Tale', /* Tai Le */
        'Talu', /* New Tai Lue */
        'Tavt', /* Tai Viet */
        'Tfng', /* Tifinagh */
        'Vaii', /* Vai */
        'Wcho', /* Wancho */
        'Yiii', /* Yi */
    ],

/* others (not included above) */
    'others' => [
        'Zmth', /* Mathematical notation */
        'Zsye', /* Symbols (Emoji variant) */
        'Zsym', /* Symbols */
        'Zxxx', /* Unwritten */
        'Zzzz', /* Unknown */
    ],
];

/* own additions to TR31 data, extrapolated from their Wikipedia descriptions */
$tr31['excluded'][] = 'Kitl';
$tr31['excluded'][] = 'Kpel';
$tr31['excluded'][] = 'Loma';
$tr31['excluded'][] = 'Nkdb';
$tr31['excluded'][] = 'Nkgb';
$tr31['excluded'][] = 'Pelm';
$tr31['excluded'][] = 'Phlv';
$tr31['excluded'][] = 'Psin';
$tr31['excluded'][] = 'Ranj';
$tr31['excluded'][] = 'Wole';

$tr31['recommended'][] = 'Aran';
$tr31['recommended'][] = 'Brai';
$tr31['recommended'][] = 'Geok';
$tr31['recommended'][] = 'Hans';
$tr31['recommended'][] = 'Hant';
$tr31['recommended'][] = 'Hrkt';
$tr31['recommended'][] = 'Kore';
$tr31['recommended'][] = 'Jamo';
$tr31['recommended'][] = 'Jpan';
$tr31['recommended'][] = 'Leke';

$tr31['limited_use'][] = 'Afak';
$tr31['limited_use'][] = 'Hanb';
$tr31['limited_use'][] = 'Moon';
$tr31['limited_use'][] = 'Shui';

$tr31['others'][] = 'Qaaa';
$tr31['others'][] = 'Qabx';
$tr31['others'][] = 'Piqd';
$tr31['others'][] = 'Sara';

/**
 * compose the expected structure
 *
 * @TODO change the frontend to use the TR31 categories directly
 */
$tr31['archaic'] = $tr31['excluded'] + $tr31['others'];
$tr31['recent'] = $tr31['recommended'] + $tr31['limited_use'] + $tr31['others'];

return $tr31;
