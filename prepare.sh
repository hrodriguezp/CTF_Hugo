#!/bin/bash
echo "[*] Preparando el entorno del reto CTF..."
chmod +x prepare.sh start.sh stop.sh remove.sh clearenv.sh
chmod +x solution/solve.sh
docker-compose build --no-cache
echo "[+] Entorno preparado correctamente."