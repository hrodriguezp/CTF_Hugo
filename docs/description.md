# 🖥️ Reto: Consola de Administración SSI - MASANZ

## 📖 Contexto
Durante una auditoría de seguridad rutinaria en la red interna del instituto, has logrado interceptar una IP que apunta a una antigua "Consola de Diagnóstico de Red" utilizada por los administradores. 

A simple vista parece una herramienta inofensiva para hacer *ping* a los servidores locales, pero los rumores dicen que el administrador era bastante descuidado y dejó varias configuraciones vulnerables, puertas traseras y archivos confidenciales olvidados en el sistema.

## 🎯 Objetivo
Tu misión es auditar esta consola web, encontrar sus puntos débiles y capturar **3 banderas (Flags)** ocultas. 

Todas las banderas siguen el formato estándar: `CTF{...}`

### 🕵️‍♂️ Misiones y Pistas:

* **Flag 1 (Reconocimiento):** A veces, el servidor te da la bienvenida y te pasa información sensible de formas que no se ven a simple vista en la pantalla principal. Revisa a fondo las comunicaciones silenciosas y el almacenamiento de sesión entre tu navegador y el servidor nada más entrar.
* **Flag 2 (Explotación):** La herramienta de diagnóstico de red parece confiar demasiado en lo que escribe el usuario. ¿Podrías engañarla para que ejecute algo más que un simple ping y te permita leer archivos internos del sistema operativo?
* **Flag 3 (Criptografía):** Hay un mensaje secreto en la sección del "Estado del Servidor". Está fuertemente protegido con cifrado de grado militar, pero sabemos que al administrador le gusta usar el nombre del curso en minúsculas (`ceti`) como contraseña para sus herramientas de terminal. ¡Saca a pasear tu OpenSSL!

¡Buena suerte, analiza cada detalle y feliz caza!