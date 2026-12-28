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
**28 Aralık 2026:** Ethereal Fantasy Princess Digital Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A highly detailed, cinematic 3D digital portrait of an {argument name="subject" default="ethereal blonde princess"}, featuring delicate doll-like features, large luminous blue eyes, and soft porcelain skin, in a medium close-up shot. She is adorned in an elaborate, textured {argument name="outfit" default="bright yellow ballgown embellished with intricate white lace trim"}, sheer tiered puffed sleeves, and detailed 3D floral appliqués on the bodice. Her voluminous wavy blonde hair is styled elegantly and intensely kissed by golden hour backlighting, creating a glowing rim light effect, accented by pastel roses and a faint blue butterfly ornament. The composition is vertical, set in a {argument name="background" default="lush, magical garden"} characterized by deep green foliage and abundant bright yellow background bokeh (shallow depth of field). Strong volumetric light bathes the scene, highlighting the detailed textures of the fabric and creating a warm, fantasy atmosphere. Masterpiece quality, ultra photorealistic rendering, 8K, inspired by high-end CGI animation and fairy tale aesthetics.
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
