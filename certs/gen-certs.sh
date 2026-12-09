#!/bin/bash
# Genera la CA interna y el certificado del balanceador (ejecutar desde Git Bash o WSL).
set -e
export MSYS_NO_PATHCONV=1  # Git Bash en Windows: no convertir "/C=ES/..." en una ruta
cd "$(dirname "$0")"
openssl genrsa -out ca.key 4096
openssl req -x509 -new -key ca.key -sha256 -days 365 -out ca.crt -subj "/C=ES/O=DAW26MER/CN=CA-DAW26MER"
openssl genrsa -out lb.key 2048
openssl req -new -key lb.key -out lb.csr -subj "/C=ES/O=DAW26MER/CN=app.daw26mer.local"
printf "subjectAltName=DNS:app.daw26mer.local,DNS:localhost,IP:10.19.8.10,IP:127.0.0.1" > san.ext
openssl x509 -req -in lb.csr -CA ca.crt -CAkey ca.key -CAcreateserial -out lb.crt -days 365 -sha256 -extfile san.ext
echo "Listo. Importa ca.crt como CA de confianza en el cliente."
