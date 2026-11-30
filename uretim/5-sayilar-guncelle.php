<?php

/*
 * README.md ve ISTATISTIK.md içindeki sayıları prompts.csv'den yeniden hesaplayıp
 * <!-- sayilar:AD:basla --> ... <!-- sayilar:AD:bitis --> işaretçilerinin arasını günceller.
 * 4-yayinla.php'den SONRA çalıştırılmalı (promptlar/*.md dosyalarının güncel olması gerekir).
 *
 *   php 5-sayilar-guncelle.php [depo-koku]
 *
 * İşaretçi dışındaki metne dokunmaz: açıklama cümleleri, "neden böyle" anlatımları
 * elle yazılmış kalır, yalnızca sayı taşıyan tablo ve satırlar yeniden üretilir.
 */

$depo = rtrim($argv[1] ?? dirname(__DIR__), '/');

const KATEGORILER = [
    'gorsel'    => ['Görsel', '🎨'],
    'metin'     => ['Metin', '✍️'],
    'kod'       => ['Kod', '💻'],
    'web'       => ['Web', '🌐'],
    'video'     => ['Video', '🎬'],
    'pazarlama' => ['Pazarlama', '📣'],
    'ses'       => ['Ses', '🎵'],
    'tasarim'   => ['Tasarım', '🖌️'],
    'mobil'     => ['Mobil', '📱'],
];

/** Yazı ağırlıklı görsel prompt türleri: difüzyon modelleri okunur yazı basamıyor. */
const YAZI_AGIRLIKLI = [
    'infographic', 'poster', 'flyer', 'thumbnail', 'banner', 'slide', 'presentation',
    'brochure', 'magazine cover', 'book cover', 'logo', 'wordmark', 'typography',
    'text overlay', 'caption', 'headline', 'chart', 'diagram', 'menu', 'invoice',
    'certificate', 'resume', 'newspaper', 'comic', 'manga', 'storyboard', 'subtitle',
    'label', 'packaging', 'billboard', 'ui', 'ux', 'app screen', 'dashboard',
    'website', 'landing page', 'mockup',
];

const KIRPMA_SINIRI_KARAKTER = 2048; // Cloudflare flux-1-schnell'in prompt alanı sınırı

/** TR biçimi: nokta binlik, virgül ondalık. Örn. tr(17086) = "17.086", tr(87.5, 1) = "87,5". */
function tr(int|float $n, int $ondalik = 0): string
{
    return number_format($n, $ondalik, ',', '.');
}

/** README'nin kategori tablosunda kullanılan biçim: virgül binlik. Örn. en(14947) = "14,947". */
function en(int $n): string
{
    return number_format($n, 0, ',', ',');
}

/**
 * Not: preg_replace_callback kasıtlı. preg_replace'in şablon dizgisinde "$1" hemen ardından
 * rakamla başlayan içerik gelince ("$1" + "14.947…") PCRE bunu "$14" (14. grup) sanıp boşa
 * düşürüyor ve rakamın baş hanesini de yiyor. Callback, döndürdüğü metni geri referans
 * olarak taramadığı için bu sorunu tamamen ortadan kaldırıyor.
 */
function metniDegistir(string $icerik, string $ad, string $yeni): string
{
    $desen = '/(<!-- sayilar:' . preg_quote($ad, '/') . ':basla -->\n).*?(\n *<!-- sayilar:' . preg_quote($ad, '/') . ':bitis -->)/s';
    $sayac = 0;
    $sonuc = preg_replace_callback($desen, fn ($m) => $m[1] . $yeni . $m[2], $icerik, 1, $sayac);
    if ($sayac !== 1) {
        fwrite(STDERR, "Uyarı: \"sayilar:$ad\" işaretçisi bulunamadı, atlandı.\n");

        return $icerik;
    }

    return $sonuc;
}

// --- prompts.csv'yi oku -----------------------------------------------
$yol = "$depo/prompts.csv";
$giris = fopen($yol, 'r');
if ($giris === false) {
    fwrite(STDERR, "Okunamadı: $yol\n");
    exit(1);
}
$baslikSatiri = fgetcsv($giris, 0, ',', '"', '');
$satirlar = [];
while (($r = fgetcsv($giris, 0, ',', '"', '')) !== false) {
    $satirlar[] = array_combine($baslikSatiri, $r);
}
fclose($giris);

$toplam = count($satirlar);
if ($toplam === 0) {
    fwrite(STDERR, "prompts.csv boş görünüyor, sayılar güncellenmedi.\n");
    exit(1);
}

// --- Tür ve kategori sayımı -------------------------------------------
$turSayim = ['image' => 0, 'text' => 0];
$katSayim = array_fill_keys(array_keys(KATEGORILER), 0);
$aracSayim = [];
$uzunluklar = [];
$toplamBayt = 0;
$gorselToplam = 0;
$gorselYaziAgirlikli = 0;
$kirpmaRiskli = 0;

$yaziDeseni = '/\b(?:' . implode('|', array_map(fn ($s) => preg_quote($s, '/'), YAZI_AGIRLIKLI)) . ')\b/i';

foreach ($satirlar as $s) {
    $turSayim[$s['type']] = ($turSayim[$s['type']] ?? 0) + 1;
    if (isset($katSayim[$s['category']])) {
        $katSayim[$s['category']]++;
    }
    $anahtar = $s['tool'] . '|' . $s['type'];
    $aracSayim[$anahtar] = ($aracSayim[$anahtar] ?? 0) + 1;

    $uzunluk = mb_strlen($s['prompt'], 'UTF-8');
    $uzunluklar[] = $uzunluk;
    $toplamBayt += strlen($s['prompt']);

    if ($s['type'] === 'image') {
        $gorselToplam++;
        if (preg_match($yaziDeseni, $s['prompt'])) {
            $gorselYaziAgirlikli++;
        }
        // Karakter sınırı yalnızca görsel üretim servisleri için geçerli (Cloudflare flux-1-schnell vb.),
        // bu yüzden yalnızca görsel promptlar arasında sayılır; pay tüm veri setine göre alınır.
        if ($uzunluk > KIRPMA_SINIRI_KARAKTER) {
            $kirpmaRiskli++;
        }
    }
}
sort($uzunluklar);

function yuzdelik(array $siraliDizi, float $y): int
{
    $i = (int) round(($y / 100) * (count($siraliDizi) - 1));

    return $siraliDizi[$i];
}

// --- README: rozet -----------------------------------------------------
$rozet = sprintf(
    '  <img src="https://img.shields.io/badge/Prompt-%s-E23D5A?style=flat-square" alt="Prompt sayısı">',
    rawurlencode(en($toplam)),
);

// --- README: giriş paragrafı --------------------------------------------
$giris = sprintf(
    "**%s prompt**, her birinin **Türkçe açıklamasıyla** — ne işe yaradığını\n" .
    "anlamak için önce İngilizce metni okumana gerek yok.\n\n" .
    "| Göz at | Veri olarak al |\n" .
    "|---|---|\n" .
    "| [Kategori kategori](#-kategoriler) | [`prompts.csv`](prompts.csv) — %s satır |",
    tr($toplam),
    tr($toplam),
);

// --- README: kategori tablosu --------------------------------------------
$satirlarMd = [];
$bolunenler = [];
foreach (KATEGORILER as $kod => [$ad, $emoji]) {
    $adet = $katSayim[$kod];
    if ($adet === 0) {
        continue;
    }
    $tekilDosya = "$depo/promptlar/$kod.md";
    $cokluDosyalar = glob("$depo/promptlar/$kod-*.md");
    sort($cokluDosyalar);

    if (file_exists($tekilDosya)) {
        $dosyalar = "[aç](promptlar/$kod.md)";
    } else {
        $n = count($cokluDosyalar);
        $bolunenler[] = "$ad kategorisi $n dosyaya bölündü";
        $baglar = [];
        $gosterilecek = $n <= 10 ? range(1, $n) : range(1, 10);
        foreach ($gosterilecek as $i) {
            $baglar[] = sprintf('[%d](promptlar/%s-%02d.md)', $i, $kod, $i);
        }
        $dosyalar = implode(' · ', $baglar);
        if ($n > 10) {
            $dosyalar .= sprintf(' … [%d](promptlar/%s-%02d.md)', $n, $kod, $n);
        }
    }

    $satirlarMd[] = "| $emoji **$ad** | " . en($adet) . " | $dosyalar |";
}

$metinToplam = $toplam - $gorselToplam;
$formul = [];
foreach (KATEGORILER as $kod => [$ad]) {
    if ($kod !== 'gorsel' && $katSayim[$kod] > 0) {
        $formul[] = tr($katSayim[$kod]);
    }
}

$tablo = "| Kategori | Prompt | Dosyalar |\n|---|---:|---|\n" . implode("\n", $satirlarMd);
if ($bolunenler) {
    $tablo .= "\n\n> " . implode('; ', $bolunenler) . ": GitHub 1 MB üstündeki markdown'ı\n" .
        "> kırpıyor, tek dosya olsa yarısı görünmezdi.";
}
$tablo .= sprintf(
    "\n\nTablodaki sayılar kategoriye göre. `prompts.csv` içindeki `type` alanına göre\n" .
    "ise %s `image` ve %s `text` var: kod, web, video, pazarlama, ses,\n" .
    "tasarım ve mobil promptları metin türünde, yani sohbet asistanına\n" .
    "yapıştırılıyor (%s = %s).",
    tr($turSayim['image'] ?? 0),
    tr($metinToplam),
    implode(' + ', $formul),
    tr($metinToplam),
);

// --- README: alt bilgi ---------------------------------------------------
$altBilgi = sprintf('  <sub>%s prompt · her birinin Türkçe açıklamasıyla · MIT</sub>', tr($toplam));

// --- Uygula: README.md -----------------------------------------------
$readme = file_get_contents("$depo/README.md");
$readme = metniDegistir($readme, 'rozet', $rozet);
$readme = metniDegistir($readme, 'giris', $giris);
$readme = metniDegistir($readme, 'tablo', $tablo);
$readme = metniDegistir($readme, 'altbilgi', $altBilgi);
file_put_contents("$depo/README.md", $readme);

// --- ISTATISTIK.md: genel (tür + kategori) --------------------------------
$genel = sprintf(
    "`prompts.csv` üzerinde ölçüldü — %s kayıt.\n\n" .
    "## Tür\n\n| Tür | Adet | Pay |\n|---|---:|---:|\n" .
    "| `image` — görsel üretimi | %s | %%%s |\n" .
    "| `text` — sohbet asistanı | %s | %%%s |\n\n" .
    "## Kategori\n\n| Kategori | Adet |\n|---|---:|\n%s",
    tr($toplam),
    tr($turSayim['image'] ?? 0), tr(($turSayim['image'] ?? 0) / $toplam * 100, 1),
    tr($turSayim['text'] ?? 0), tr(($turSayim['text'] ?? 0) / $toplam * 100, 1),
    implode("\n", array_map(
        fn ($kod) => '| ' . KATEGORILER[$kod][0] . ' | ' . tr($katSayim[$kod]) . ' |',
        array_keys(KATEGORILER),
    )),
);

// --- ISTATISTIK.md: önerilen araç -----------------------------------------
$aracEtiket = [
    'chatgpt-gorsel|image' => 'ChatGPT (görsel)',
    'gemini-gorsel|image' => 'Gemini (görsel)',
    'chatgpt|text' => 'ChatGPT',
    'midjourney|image' => 'Midjourney',
    'firefly|image' => 'Firefly',
    'stable-diffusion|image' => 'Stable Diffusion',
];
arsort($aracSayim);
$aracSatirlari = [];
foreach ($aracSayim as $anahtar => $adet) {
    $etiket = $aracEtiket[$anahtar] ?? explode('|', $anahtar)[0];
    $aracSatirlari[] = "| $etiket | " . tr($adet) . ' |';
}
$aracBlok = "| Araç | Adet |\n|---|---:|\n" . implode("\n", $aracSatirlari);

// --- ISTATISTIK.md: prompt uzunluğu ---------------------------------------
$uzunlukBlok = sprintf(
    "| | Karakter |\n|---|---:|\n" .
    "| En kısa | %s |\n| %%25 | %s |\n| **Ortanca** | **%s** |\n" .
    "| %%75 | %s |\n| %%90 | %s |\n| %%99 | %s |\n| En uzun | %s |\n\n" .
    "Toplam **%s MB** prompt metni.\n\n" .
    "Bu dağılımın pratik bir sonucu var: en uzun promptlar birçok servisin\n" .
    "sınırını aşıyor. Cloudflare `flux-1-schnell` `prompt` alanını 2.048\n" .
    "karakterle sınırlıyor; Pollinations klasik promptu adresin içine koyduğu\n" .
    "için uzun metinde HTTP 500 dönüyor. Yani promptların yaklaşık **%%%s'i**\n" .
    "kırpılmadan gönderilemiyor.",
    tr($uzunluklar[0]),
    tr(yuzdelik($uzunluklar, 25)),
    tr(yuzdelik($uzunluklar, 50)),
    tr(yuzdelik($uzunluklar, 75)),
    tr(yuzdelik($uzunluklar, 90)),
    tr(yuzdelik($uzunluklar, 99)),
    tr(end($uzunluklar)),
    tr($toplamBayt / 1024 / 1024, 1),
    tr(round($kirpmaRiskli / $toplam * 100)),
);

// --- ISTATISTIK.md: yazı ağırlıklı görseller -------------------------------
$yaziUst = sprintf(
    "%s görsel promptun **%s'u (%%%s)** okunabilir yazı istiyor:\n" .
    'infografik, afiş, logo, arayüz ekranı, tablo, altyazı…',
    tr($gorselToplam),
    tr($gorselYaziAgirlikli),
    tr(round($gorselYaziAgirlikli / $gorselToplam * 100)),
);
$yaziAlt = sprintf(
    "Geriye kalan **%s** prompt sahne, portre ve ürün işi — modellerin iyi\nolduğu alan.",
    tr($gorselToplam - $gorselYaziAgirlikli),
);

// --- Uygula: ISTATISTIK.md --------------------------------------------
$istat = file_get_contents("$depo/ISTATISTIK.md");
$istat = metniDegistir($istat, 'genel', $genel);
$istat = metniDegistir($istat, 'arac', $aracBlok);
$istat = metniDegistir($istat, 'uzunluk', $uzunlukBlok);
$istat = metniDegistir($istat, 'yazi-ust', $yaziUst);
$istat = metniDegistir($istat, 'yazi-alt', $yaziAlt);
file_put_contents("$depo/ISTATISTIK.md", $istat);

fwrite(STDERR, "Sayılar güncellendi: $toplam prompt (README.md, ISTATISTIK.md).\n");
