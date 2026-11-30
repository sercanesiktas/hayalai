#!/usr/bin/env bash
# Kaynak katalogları yeniden çeker, veri setini ve sayıları yeniden üretir.
#
#   bash uretim/guncelle.sh
#
# Değişiklik olup olmadığına "git status" ile bakılır, bu betik commit atmaz.
# .github/workflows/veri-guncelle.yml haftalık bunu çalıştırıp fark varsa commit'ler.
set -euo pipefail

DEPO="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
GECICI="$(mktemp -d)"
trap 'rm -rf "$GECICI"' EXIT

echo "Kaynaklar çekiliyor..."
git clone --depth 1 https://github.com/f/awesome-chatgpt-prompts "$GECICI/metin" --quiet
git clone --depth 1 https://github.com/YouMind-OpenLab/ai-image-prompts-skill "$GECICI/gorsel" --quiet

echo "Pipeline çalışıyor..."
php "$DEPO/uretim/1-cozumle.php" "$GECICI" "$GECICI/metin/prompts.csv"
php "$DEPO/uretim/3-gorsel-cozumle.php" "$GECICI" "$GECICI/gorsel/references"
php "$DEPO/uretim/4-yayinla.php" "$GECICI" "$DEPO"
php "$DEPO/uretim/5-sayilar-guncelle.php" "$DEPO"

echo "Bitti. \"git status\" ile değişiklikleri gör."
