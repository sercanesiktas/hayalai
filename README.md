<h1 align="center">
  <a href="https://hayalai.app">
    <img height="64" alt="HayalAI" src="tanitim/logo.webp">
    <br>
    HayalAI
  </a>
</h1>

<p align="center">
  <strong>Türkçe açıklamalı açık prompt kütüphanesi</strong><br>
  <sub>ChatGPT, Gemini, Claude, Midjourney, Sora ve diğerleriyle çalışır</sub>
</p>

<p align="center">
  <a href="https://hayalai.app"><img src="https://img.shields.io/badge/Site-hayalai.app-8B7BFF?style=flat-square" alt="Site"></a>
  <!-- sayilar:rozet:basla -->
  <img src="https://img.shields.io/badge/Prompt-18%2C370-E23D5A?style=flat-square" alt="Prompt sayısı">
  <!-- sayilar:rozet:bitis -->
  <img src="https://img.shields.io/badge/Dil-T%C3%BCrk%C3%A7e%20a%C3%A7%C4%B1klamal%C4%B1-2FBF71?style=flat-square" alt="Türkçe">
  <a href="LICENSE"><img src="https://img.shields.io/badge/Lisans-MIT-b9b4d0?style=flat-square" alt="Lisans"></a>
</p>

<p align="center">
  <a href="#-kategoriler">📚 Promptlara göz at</a> •
  <a href="https://sercanesiktas.github.io/hayalai/">🔎 Ara</a> •
  <a href="prompts.csv">📄 Tüm veri (CSV)</a> •
  <a href="https://hayalai.app">✨ Örnek çıktılarıyla gör</a> •
  <a href="SAGLAYICI-NOTLARI.md">🔧 Saha notları</a> •
  <a href="ISTATISTIK.md">📊 Sayılar</a>
</p>

<p align="center">
  <a href="https://hayalai.app">
    <img src="tanitim/hayalai.png" alt="HayalAI" width="880">
  </a>
</p>

---

## Bu ne?

<!-- sayilar:giris:basla -->
**18.370 prompt**, her birinin **Türkçe açıklamasıyla** — ne işe yaradığını
anlamak için önce İngilizce metni okumana gerek yok.

| Göz at | Veri olarak al |
|---|---|
| [Kategori kategori](#-kategoriler) | [`prompts.csv`](prompts.csv) — 18.370 satır |
<!-- sayilar:giris:bitis -->
| [Arama sayfası](https://sercanesiktas.github.io/hayalai/) — başlık ve açıklamada arar | `title, category, type, tool, description_tr, prompt` |
| [hayalai.app](https://hayalai.app) — örnek çıktılarıyla | |

Promptların ne ürettiğini **görmek** istiyorsan
[hayalai.app](https://hayalai.app): her görsel promptun örneği gerçekten o
promptla üretildi — internetten bulunmuş süs görseli değil.

---

## Günün promptu

<!-- gunun-promptu:basla -->
**13 Aralık 2026:** Mom and boy

> Verilen konuda uzman gibi cevap verir. ChatGPT, Gemini veya Claude gibi sohbet asistanlarına yapıştırıp kullanırsın. Prompt metni İngilizce. Hazır katalog promptu.

```
Couple photo;
Regular photography
Realistic;
Same angle as the reference photo;
The boy's face is 100% identical.
Photo pose; Young adult woman and child sitting side by side on the sofa in the reference photo;
Woman's outfit: White shirt with red flower embroidery, long red flared skirt, red scarf;
Child's outfit: White dress and jeans
3-year-old child, 1 meter tall
Woman's accessories: 4 cm gold bracelet, gold necklace
With hijab - hair visible from under the scarf and exactly unchanged as in the reference (same color, length, hairline, hair loss); 100% original face preserved with natural skin texture/pores; 100% made from facial features without changing the reference photo; Soft and warm interior lighting; No text, no logo, no watermark.
Pay attention to all the sentences and implement them.
The child's face should be copied exactly
The proportions of the mother and child should be maintained: mother's height is 165 cm, child's height is 100 cm
Choose a beautiful mother and son photo pose for them
```

<sub>Önceki günler: [gunun-promptu/](gunun-promptu/)</sub>
<!-- gunun-promptu:bitis -->

---

## 📚 Kategoriler

<!-- sayilar:tablo:basla -->
| Kategori | Prompt | Dosyalar |
|---|---:|---|
| 🎨 **Görsel** | 15,147 | [1](promptlar/gorsel-01.md) · [2](promptlar/gorsel-02.md) · [3](promptlar/gorsel-03.md) · [4](promptlar/gorsel-04.md) · [5](promptlar/gorsel-05.md) · [6](promptlar/gorsel-06.md) · [7](promptlar/gorsel-07.md) · [8](promptlar/gorsel-08.md) · [9](promptlar/gorsel-09.md) · [10](promptlar/gorsel-10.md) … [38](promptlar/gorsel-38.md) |
| ✍️ **Metin** | 2,634 | [1](promptlar/metin-01.md) · [2](promptlar/metin-02.md) · [3](promptlar/metin-03.md) · [4](promptlar/metin-04.md) · [5](promptlar/metin-05.md) · [6](promptlar/metin-06.md) · [7](promptlar/metin-07.md) |
| 💻 **Kod** | 303 | [aç](promptlar/kod.md) |
| 🌐 **Web** | 76 | [aç](promptlar/web.md) |
| 🎬 **Video** | 120 | [aç](promptlar/video.md) |
| 📣 **Pazarlama** | 36 | [aç](promptlar/pazarlama.md) |
| 🎵 **Ses** | 21 | [aç](promptlar/ses.md) |
| 🖌️ **Tasarım** | 22 | [aç](promptlar/tasarim.md) |
| 📱 **Mobil** | 11 | [aç](promptlar/mobil.md) |

> Görsel kategorisi 38 dosyaya bölündü; Metin kategorisi 7 dosyaya bölündü: GitHub 1 MB üstündeki markdown'ı
> kırpıyor, tek dosya olsa yarısı görünmezdi.

Tablodaki sayılar kategoriye göre. `prompts.csv` içindeki `type` alanına göre
ise 15.147 `image` ve 3.223 `text` var: kod, web, video, pazarlama, ses,
tasarım ve mobil promptları metin türünde, yani sohbet asistanına
yapıştırılıyor (2.634 + 303 + 76 + 120 + 36 + 21 + 22 + 11 = 3.223).
<!-- sayilar:tablo:bitis -->

---

## Nasıl kullanılır

**1. Kopyala-yapıştır.** Kategori dosyasını aç, beğendiğin promptu kod
bloğundan kopyala, aracına yapıştır.

**2. Veri olarak.** `prompts.csv` tek dosyada her şey:

```python
import pandas as pd
df = pd.read_csv("prompts.csv")

df[df.category == "gorsel"].sample(5)          # rastgele beş görsel promptu
df[df.prompt.str.contains("cinematic", case=False)]   # kelimeye göre
```

**3. Çalıştırarak.** [hayalai.app](https://hayalai.app) üzerinde promptu
siteden çıkmadan çalıştırıp çıktısını görebilirsin.

---

## Alanlar

| Alan | Açıklama |
|---|---|
| `title` | Promptun adı |
| `category` | gorsel · metin · kod · web · video · pazarlama · ses · tasarim · mobil |
| `type` | `image` ya da `text` |
| `tool` | Önerilen araç: chatgpt, midjourney, gemini, claude … |
| `description_tr` | **Türkçe açıklama** — promptun ne yaptığı |
| `prompt` | Promptun tam metni |

---

## 📖 Belgeler

| | |
|---|---|
| [**ISTATISTIK.md**](ISTATISTIK.md) | Veri setinin sayıları: tür, kategori, araç dağılımı, prompt uzunluğu, difüzyonun beceremediği %20 |
| [**SAGLAYICI-NOTLARI.md**](SAGLAYICI-NOTLARI.md) | Saha notları: hangi model yüzü koruyor, ücretsiz katmanlar gerçekte ne veriyor, görsel başına maliyet, saatlere mal olan tuzaklar |
| [**uretim/**](uretim/) | Veri setini üreten betikler: kategori seçimi, araç ataması, Türkçe açıklama çıkarımı, CSV ve markdown üretimi |
| [**karakter-testi**](https://github.com/sercanesiktas/karakter-testi) | Görsel modellerin Türkçe harfleri (ş, ğ, ı, İ) doğru yazıp yazmadığını ölçen test seti |
| [**hayalai-mcp**](https://github.com/sercanesiktas/hayalai-mcp) | Kütüphanede Claude, Cursor gibi araçlardan arama yapan MCP sunucusu |
| [**LISANS-KAYNAKLAR.md**](LISANS-KAYNAKLAR.md) | Promptların geldiği kataloglar ve lisans metinleri |
| [**CONTRIBUTING.md**](CONTRIBUTING.md) | Prompt eklemek, hata bildirmek, koda katkı |

---

## Lisans

Depodaki betikler ve Türkçe açıklamalar MIT. Metin promptları
[prompts.chat](https://github.com/f/awesome-chatgpt-prompts) kataloğundan
(CC0), görsel promptlar
[YouMind-OpenLab/ai-image-prompts-skill](https://github.com/YouMind-OpenLab/ai-image-prompts-skill)
kataloğundan (MIT) geliyor. Lisans metinleri
[LISANS-KAYNAKLAR.md](LISANS-KAYNAKLAR.md) dosyasında.

<p align="center">
  <a href="https://hayalai.app"><b>hayalai.app</b></a><br>
  <!-- sayilar:altbilgi:basla -->
  <sub>18.370 prompt · her birinin Türkçe açıklamasıyla · MIT</sub>
  <!-- sayilar:altbilgi:bitis -->
</p>
