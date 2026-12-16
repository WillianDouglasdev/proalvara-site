#!/bin/sh
# Monta a DEMONSTRAÇÃO estática do blog (usada pela Vercel). Resultado em demo-dist/
set -e
cd "$(dirname "$0")/.."
rm -rf demo-dist
mkdir -p demo-dist/admin
cp -R demo/. demo-dist/
cp -R assets demo-dist/assets
cp admin/admin.css demo-dist/admin/admin.css
cp -R admin/vendor demo-dist/admin/vendor
echo "Demonstração pronta em demo-dist/"
