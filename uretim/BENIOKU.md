# Veri seti nasıl üretiliyor

Bu klasördeki betikler `prompts.csv`, `promptlar/` ve `docs/arama.json`
dosyalarını üretir. Sayıların nereden geldiği, kategorinin neye göre
seçildiği, açıklamanın nasıl yazıldığı burada görülebilir.

PHP 8.1 ya da üstü yeter, ek paket gerekmiyor.

## Akış

```
prompts.chat CSV ──► 1-cozumle.php ──────────┐
                                             ├─► 4-yayinla.php ─► prompts.csv
görsel katalog ───► 3-gorsel-cozumle.php ────┘                    promptlar/*.md
                                                                  docs/arama.json
```

| Dosya | İşi |
|---|---|
| `1-cozumle.php` | prompts.chat CSV'sini (CC0) satırlara çevirir |
| `3-gorsel-cozumle.php` | Görsel prompt kataloğunu (MIT) satırlara çevirir, müstehcen olanları eler |
| `gorsel-yardimcilar.php` | Araç seçimi, Türkçe açıklama, görev çıkarımı |
| `4-yayinla.php` | İki kataloğu birleştirir, CSV'yi, markdown dosyalarını ve arama dizinini yazar |
| `5-sayilar-guncelle.php` | README.md ve ISTATISTIK.md'deki sayıları `prompts.csv`'den yeniden hesaplar |
| `guncelle.sh` | İki kaynağı yeniden çeker, dörtünü sırayla çalıştırır |
| `gunun-promptu.php` | Günün promptunu seçer, README'yi ve `gunun-promptu/` arşivini günceller |

```
php 1-cozumle.php        <calisma-klasoru> prompts.csv
php 3-gorsel-cozumle.php <calisma-klasoru> <katalog>/references
php 4-yayinla.php        <calisma-klasoru>
```

`4-yayinla.php` ikinci argüman olarak depo kökünü alabilir, vermezsen
bu klasörün bir üstüne yazar.

## Üç karar

**Kategori başlıktan seçiliyor, gövdeden değil.** Gövdede anahtar kelime
aramak denendi: "Florist" promptunun metninde *design* geçtiği için
tasarıma, "Chemical Reactor" gövdesinde *html* geçtiği için web'e
düşüyordu. Başlık, promptun ne olduğunu söyleyen tek güvenilir alan.

**Açıklama promptun ne yaptığını söylüyor, ama yalnızca güvenilir alandan.**
İlk sürüm şablon cümle kuruyordu ("'LinkedIn: Recommendation request' rolünü
üstlenen prompt"), bu adı tekrar etmekten başka bir şey değildi. İkinci sürüm
promptun ilk 2.000 karakterinde anahtar kelime arıyordu ve rastgele örnekte
yaklaşık yarısı yanlıştı: "Sudoku Game" özgeçmiş hazırlayan, "NixOS Linux
Specialist" çeviri yapan bir prompt sayılıyordu. Şimdi önce başlığa bakılıyor,
yoksa yalnızca promptun başındaki "act as ..." rol tanımına. Bulamazsa
tahmin etmiyor, genel cümle yazıyor. Ölçülen etkisi:

| | Önce | Sonra |
|---|---:|---:|
| Görsel promptta konusu belirsiz açıklama | 4.138 | 1.598 |
| Metin promptunda genel cümle ("uzman gibi cevap verir") | 442 | 797 |
| Benzersiz açıklama sayısı | 784 | 1.155 |

Metindeki genel cümle sayısı arttı çünkü artık yanlış etiket yerine
bilmediğini söylüyor. Elle bakılan 45 örnekte yanlış oranı yaklaşık %10.

**Alan etiketi kaldırıldı.** Promptun hangi sektöre ait olduğunu metinden
çıkarmayı denedik ve kendinden emin biçimde yanlış sonuçlar verdi:
"Ethereum Developer" → *Hukuk* (metinde *smart contract* geçiyor diye),
hac planlama promptu → *Güvenlik* (metinde *security* geçiyor diye).
Yanlış etiket, etiketsizlikten kötüdür.

## Bilinen sınırlar

- Açıklamalar anahtar kelimeyle çıkarılıyor, çeviri değil. Bu yüzden bazı
  promptlarda görev cümlesi yanlış olabiliyor. Yanlış bir tanım gördüysen
  issue aç.
- Görsel promptların açıklaması konu ve üslup kalıbından kuruluyor ("fotogerçekçi
  portre üretmek için hazır prompt"). Metinden çıkarılabilen ayrıntı bu kadar.
- İngilizce dışındaki başlıklar (Çince, Arapça, Portekizce) çoğunlukla genel
  cümleye düşüyor.
- Müstehcen içerik süzgeci kelime taramasıdır, kalanın tamamen temiz olduğunu
  garanti etmez.
- 65.000 baytı aşan promptlar veri setine alınmıyor.

## Kaynaklar ve lisans

Metin promptları [prompts.chat](https://github.com/f/awesome-chatgpt-prompts)
(CC0), görsel promptlar
[YouMind-OpenLab/ai-image-prompts-skill](https://github.com/YouMind-OpenLab/ai-image-prompts-skill)
(MIT). Lisans metinleri için [LISANS-KAYNAKLAR.md](../LISANS-KAYNAKLAR.md).

---

[← README](../README.md)


## Otomatik güncelleme

Kaynak kataloglar (özellikle prompts.chat) aktif olarak büyüyor. `guncelle.sh`
her ikisini yeniden çekip veri setini ve sayıları yeniden üretir:

```bash
bash uretim/guncelle.sh
git status   # ne değişti gör
```

`.github/workflows/veri-guncelle.yml` bunu haftalık çalıştırır, fark varsa
otomatik commit'leyip ana dala gönderir. `5-sayilar-guncelle.php` README.md
ve ISTATISTIK.md'deki sayı taşıyan tablo ve paragrafları
`<!-- sayilar:AD:basla -->` / `<!-- sayilar:AD:bitis -->` işaretçilerinin
arasında yeniden üretir; açıklama cümlelerine dokunmaz.

**Bilinen oynaklık.** İki kaynak da bağımsız geliştiriciler tarafından
güncelleniyor. Aynı başlıklı bir prompt her iki katalogda da varsa metin
tarafı kazanır (bkz. `4-yayinla.php`); kaynaklardan biri güncellenince hangi
tarafın kazandığı — ve dolayısıyla açıklama metni — değişebilir. Bu bir hata
değil, canlı kaynaklardan otomatik çekmenin doğal sonucu.
