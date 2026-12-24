#!/usr/bin/env bash
# Compiles the library for this computer into prebuilt/.
# Needs ../astroeph and ../astroeph-c beside this folder.
set -euo pipefail
here=$(cd "$(dirname "$0")/.." && pwd)
cd "$here/../astroeph-c"
source tools/env.sh
cargo build --release
case $(uname -s) in
  Darwin) os=macos file=libastroeph.dylib ;;
  Linux) os=linux file=libastroeph.so ;;
  *) os=windows file=astroeph.dll ;;
esac
case $(uname -m) in arm64 | aarch64) arch=arm64 ;; *) arch=x64 ;; esac
mkdir -p "$here/prebuilt/$os-$arch"
cp "target/release/$file" "$here/prebuilt/$os-$arch/$file"
echo "prebuilt/$os-$arch/$file"
