# Veri setinin sayıları

<!-- sayilar:genel:basla -->
`prompts.csv` üzerinde ölçüldü — 18.370 kayıt.

## Tür

| Tür | Adet | Pay |
|---|---:|---:|
| `image` — görsel üretimi | 15.147 | %82,5 |
| `text` — sohbet asistanı | 3.223 | %17,5 |

## Kategori

| Kategori | Adet |
|---|---:|
| Görsel | 15.147 |
| Metin | 2.634 |
| Kod | 303 |
| Web | 76 |
| Video | 120 |
| Pazarlama | 36 |
| Ses | 21 |
| Tasarım | 22 |
| Mobil | 11 |
<!-- sayilar:genel:bitis -->

Kategori promptun **başlığından** seçiliyor, gövdesinden değil. Gövdede
aramak denendi ve felaketti: "Florist" promptunun metninde *design*
geçtiği için tasarıma, "Chemical Reactor" gövdesinde *html* geçtiği için
web'e düşüyordu. Başlık, promptun ne olduğunu söyleyen tek güvenilir alan.

## Önerilen araç

<!-- sayilar:arac:basla -->
| Araç | Adet |
|---|---:|
| ChatGPT (görsel) | 10.545 |
| Gemini (görsel) | 4.396 |
| ChatGPT | 3.223 |
| Midjourney | 184 |
| Stable Diffusion | 12 |
| Firefly | 10 |
<!-- sayilar:arac:bitis -->

Hiçbir prompt "fark etmez" ile bırakılmadı — her birine uygun bir araç
atandı, uygun bulunmayanlar ChatGPT'ye yönlendirildi.

## Prompt uzunluğu

<!-- sayilar:uzunluk:basla -->
| | Karakter |
|---|---:|
| En kısa | 17 |
| %25 | 541 |
| **Ortanca** | **1.193** |
| %75 | 2.287 |
| %90 | 2.962 |
| %99 | 13.657 |
| En uzun | 63.973 |

Toplam **30,8 MB** prompt metni.

Bu dağılımın pratik bir sonucu var: en uzun promptlar birçok servisin
sınırını aşıyor. Cloudflare `flux-1-schnell` `prompt` alanını 2.048
karakterle sınırlıyor; Pollinations klasik promptu adresin içine koyduğu
için uzun metinde HTTP 500 dönüyor. Yani promptların yaklaşık **%23'i**
kırpılmadan gönderilemiyor.
<!-- sayilar:uzunluk:bitis -->

Bir de sessiz bir tuzak: MySQL'de `TEXT` 65.535 **bayt** ve katı olmayan
kipte sessizce kırpıyor. İlk ölçümde (2026-11), 69.145 baytlık bir prompt
3.609 bayt olarak kaydedilmişti — veri seti büyüdükçe en uzun prompt
değişebilir, ama sınır aynı kalıyor. Bu veri setiyle çalışacaksan
`MEDIUMTEXT` kullan.

## Difüzyonun beceremediği promptlar

<!-- sayilar:yazi-ust:basla -->
15.147 görsel promptun **2.910'u (%19)** okunabilir yazı istiyor:
infografik, afiş, logo, arayüz ekranı, tablo, altyazı…
<!-- sayilar:yazi-ust:bitis -->

Difüzyon modelleri harf basamıyor; bu promptlarda çıktı her seferinde
harfe benzeyen ama hiçbir şey demeyen şekillerle doluyor. Otomatik örnek
görsel üretirken bunları elemek gerekiyor — bozuk bir örnek, örneksiz
bırakmaktan kötü.

Ölçümde kullanılan kalıp:

```
infographic · poster · flyer · thumbnail · banner · slide · presentation
brochure · magazine cover · book cover · logo · wordmark · typography
text overlay · caption · headline · chart · diagram · menu · invoice
certificate · resume · newspaper · comic · manga · storyboard · subtitle
label · packaging · billboard · ui · ux · app screen · dashboard
website · landing page · mockup
```

<!-- sayilar:yazi-alt:basla -->
Geriye kalan **12.237** prompt sahne, portre ve ürün işi — modellerin iyi
olduğu alan.
<!-- sayilar:yazi-alt:bitis -->

---

[← README](README.md)
