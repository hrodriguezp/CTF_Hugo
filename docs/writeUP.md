# 📝 Writeup Oficial - Resolución del CTF MASANZ

Este documento detalla los pasos técnicos necesarios para resolver manualmente la máquina vulnerable y obtener las 3 flags del reto.

---

## 🚩 FLAG 1: Fase de Reconocimiento Web (Cookies)
**Categoría:** Información Sensible en Cabeceras HTTP.

1.  **Procedimiento:** Accedemos a la URL principal `http://localhost:8080`.
2.  **Análisis:** Como parte de la fase de reconocimiento pasivo, inspeccionamos los datos que el servidor envía al navegador. Abrimos las **Herramientas de Desarrollador** (`F12`).
3.  **Localización:** Navegamos a la pestaña **Application** (Aplicación) -> **Storage** -> **Cookies**.
4.  **Explotación:** Al seleccionar el dominio local, observamos una cookie llamada `flag_reconocimiento`. El servidor utiliza la función `setrawcookie` en PHP para enviar la flag sin codificación URL, permitiendo ver las llaves `{}` directamente en el valor de la cookie.

**Resultado:** `CTF{1_Fl4G_HUG0_M4S4NZ}`

---

## 🚩 FLAG 2: Fase de Explotación (OS Command Injection)
**Categoría:** Inyección de Comandos del Sistema Operativo.

1.  **Vulnerabilidad:** El formulario de diagnóstico de red utiliza la función `system()` de PHP, concatenando la entrada del usuario directamente al comando de shell (`ping -c 1 $command`) sin ningún tipo de filtrado o sanitización.
2.  **Inyección:** En sistemas Linux/Unix, el punto y coma (`;`) permite ejecutar comandos de forma secuencial. Introducimos en el formulario el siguiente *payload* para listar el contenido del directorio `/var`:
    ```text
    127.0.0.1; ls -la /var
    ```
3.  **Descubrimiento:** El servidor nos devuelve el resultado del ping y, acto seguido, el listado de archivos del sistema. Identificamos un archivo con nombre sospechoso: `secret_flag2.txt`.
4.  **Lectura:** Explotamos de nuevo la vulnerabilidad para leer el contenido de dicho archivo mediante el comando `cat`:
    ```text
    127.0.0.1; cat /var/secret_flag2.txt
    ```

**Resultado:** `CTF{2_R0DR1GUEz_P1N1ll4_C3t1}`

---

## 🚩 FLAG 3: Fase de Criptografía (OpenSSL)
**Categoría:** Criptografía Simétrica (AES-256-CBC).

1.  **Acceso:** Navegamos a la sección "Estado del Servidor" a través del enlace en el index o mediante la URL: `index.php?page=templates/flag.html`.
2.  **Identificación:** Encontramos una cadena codificada en Base64. El prefijo `U2FsdGVkX1` delata que ha sido generada con la herramienta OpenSSL y contiene una "Salt" (Sal).
3.  **Pista Clave:** El enunciado del reto indica que la contraseña para el descifrado es la palabra `ceti`.
4.  **Resolución:** Utilizamos la terminal de nuestro sistema local para realizar el descifrado simétrico. El comando decodifica el Base64 (`-a`), aplica el algoritmo AES-256 en modo CBC (`-aes-256-cbc`) y utiliza la derivación de clave moderna (`-pbkdf2`):
    ```bash
    echo "[CADENA_EN_ROJO_COPIADA]" | openssl enc -aes-256-cbc -d -a -pass pass:ceti -pbkdf2
    ```
    *(Sustituyendo `[CADENA_EN_ROJO_COPIADA]` por el texto actual que muestra la web).*

**Resultado:** `CTF{3_CTF_C0MPL3T4D0_MASANZ}`

---

## 🏁 Conclusión
El reto ha permitido poner en práctica tres pilares fundamentales de la asignatura de Seguridad en Sistemas de Información:
* **Reconocimiento:** Identificación de fugas de información en metadatos y cabeceras de sesión.
* **Seguridad en el Código:** Importancia de validar las entradas del usuario para prevenir vulnerabilidades de ejecución remota de código (RCE).
* **Criptografía:** Implementación de cifrado robusto y comprensión de la diferencia entre codificación (Base64) y cifrado (AES).