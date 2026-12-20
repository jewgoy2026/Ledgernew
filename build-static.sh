#!/usr/bin/env bash
# Pré-renderiza o site PHP (dev server local) em HTML estático para o Worker Cloudflare.
# Saída: build/static/<locale>/<template>/index.html + build/static/assets
set -euo pipefail

cd "$(dirname "$0")"
BASE="http://127.0.0.1:8077"
OUT="build/static"

LOCALES=(en cs ja de es fr pt-br zh-cn id)
TEMPLATES=(home company what-is-a-hardware-wallet why-ledger-is-secure press-and-media security accessibility terms-of-use faqs affiliate)

serve_up() { curl -s -o /dev/null -m 3 "$BASE/" ; }
if ! serve_up; then
  echo "Dev server $BASE fora do ar — subindo php -S…" >&2
  nohup php -S 127.0.0.1:8077 -t public router.php >/tmp/ledger-dev2.log 2>&1 &
  for i in $(seq 1 20); do serve_up && break; sleep 0.5; done
fi

fetch() { # fetch <path> <dest>
  mkdir -p "$(dirname "$2")"
  code=$(curl -sL -o "$2" -w '%{http_code}' "$BASE$1")
  if [ "$code" != "200" ]; then
    echo "WARN $1 → HTTP $code" >&2
  fi
}

for locale in "${LOCALES[@]}"; do
  prefix=""
  [ "$locale" != "en" ] && prefix="/$locale"

  for tpl in "${TEMPLATES[@]}"; do
    if [ "$tpl" = "home" ]; then
      path="$prefix/"
    else
      path="$prefix/$tpl"
    fi
    dest="$OUT/$locale/$tpl/index.html"
    [ "$tpl" = "home" ] && dest="$OUT/$locale/index.html"
    fetch "$path" "$dest"
  done

  # connection-guide: as etapas mudam só por query string ($_GET model/step), então
  # pré-renderizamos cada variante real do funil em subpastas.
  CG="$OUT/$locale/connection-guide"
  MODELS=(nano-s-plus nano-x stax flex)

  fetch "$prefix/connection-guide"                       "$CG/index.html"
  fetch "$prefix/connection-guide?step=models"           "$CG/models/index.html"

  for m in "${MODELS[@]}"; do
    fetch "$prefix/connection-guide?model=$m&step=preview" "$CG/preview/$m/index.html"

    # Escolha de forma de conexão: Bluetooth ou USB-C (novo passo do funil).
    fetch "$prefix/connection-guide?model=$m&step=pair" "$CG/pair/$m/index.html"

    # Simulações de conexão: cabo (usb) e pareamento sem fio (bluetooth).
    fetch "$prefix/connection-guide?model=$m&step=connect"  "$CG/connect/$m/index.html"
    fetch "$prefix/connection-guide?model=$m&step=bluetooth" "$CG/bluetooth/$m/index.html"

    # Todo modelo passa pelo card "Verify and Continue" antes da coleta,
    # então o passo confirm existe para todos eles.
    fetch "$prefix/connection-guide?model=$m&step=confirm" "$CG/confirm/$m/index.html"

    # etapa final de seed/backup (confirmação → coleta das palavras)
    fetch "$prefix/connection-guide?model=$m&step=backup" "$CG/backup/$m/index.html"
  done
done

echo "Copiando assets…"
rm -rf "$OUT/assets"
cp -r public/assets "$OUT/assets"

# O vídeo (52MB) estoura o limite de 25MiB por asset do Worker.
# Fica fora do bundle; o worker faz fallback de /assets/* pra VPS.
rm -f "$OUT/assets/media/hardware-wallet-film.mp4"

count=$(find "$OUT" -name '*.html' | wc -l)
size=$(du -sh "$OUT" | cut -f1)
echo "HTMLs: $count | Tamanho total: $size"
