# 🛡️ Proyecto CTF - Seguridad en Sistemas de Información (SSI)

Bienvenido a la máquina **Consola de Administración SSI - MASANZ**. Este proyecto es un reto CTF (Capture The Flag) diseñado para evaluar vulnerabilidades web clásicas y criptografía aplicada, abarcando diferentes fases de una auditoría de seguridad.

## 🎯 Resumen de Vulnerabilidades
El reto consta de 3 banderas (`flags`) divididas en las siguientes categorías:
1. **Reconocimiento Web (Cookies):** Inspección de cabeceras de sesión HTTP sin codificar.
2. **Explotación (OS Command Injection):** Ejecución remota de comandos evadiendo un formulario de diagnóstico de red (`system()` en PHP).
3. **Criptografía (AES-256-CBC):** Descifrado de una cadena en Base64 utilizando la herramienta OpenSSL con clave simétrica y Sal (`-salt`).

## 🚀 Instalación y Despliegue
Para levantar la máquina vulnerable en tu equipo local, asegúrate de tener Docker y Docker Compose instalados. Abre tu terminal (Git Bash recomendado en Windows) y ejecuta los siguientes comandos:

```bash
# 1. Limpiar el entorno previo (si existe)
bash clearenv.sh

# 2. Generar credenciales dinámicas y preparar el entorno
bash prepare.sh

# 3. Levantar el contenedor
./start.sh