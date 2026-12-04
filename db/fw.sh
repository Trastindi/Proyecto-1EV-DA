#!/bin/bash
# Firewall del nodo 4: el puerto 3306 solo acepta a los backends.
#  - 10.19.8.11 : nodo 2 (contenedor web-linux, conexion directa)
#  - 10.19.8.1  : puerta de enlace de la red Docker; asi llega el trafico del
#                 nodo 3 (IIS) a traves del puerto publicado en 10.19.8.129.
# El balanceador (10.19.8.10) NO esta en la lista -> queda bloqueado.
ALLOWED="${ALLOWED_IPS:-10.19.8.11 10.19.8.1}"

if iptables -F INPUT 2>/dev/null; then
  iptables -A INPUT -i lo -j ACCEPT
  iptables -A INPUT -m conntrack --ctstate ESTABLISHED,RELATED -j ACCEPT
  for ip in $ALLOWED; do
    iptables -A INPUT -p tcp --dport 3306 -s "$ip" -j ACCEPT
  done
  iptables -A INPUT -p tcp --dport 3306 -j DROP
  echo "[fw] 3306 permitido solo para: $ALLOWED"
else
  echo "[fw] AVISO: no se pudo aplicar iptables (falta NET_ADMIN?). Solo protege el usuario de BD." >&2
fi

exec docker-entrypoint.sh "$@"
