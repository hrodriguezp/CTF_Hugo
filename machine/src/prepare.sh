#!/bin/bash

# Generar Flag 2
echo "CTF{2_R0DR1GUEz_P1N1ll4_C3t1}" > /var/secret_flag2.txt
chmod 644 /var/secret_flag2.txt

# Generar Flag 3 cifrada con la clave 'ceti'
CIPHER=$(echo "CTF{3_CTF_C0MPL3T4D0_MASANZ}" | openssl enc -aes-256-cbc -a -salt -pass pass:ceti -pbkdf2)
sed -i "s|CIPHER_TEXT_HERE|$CIPHER|g" /var/www/html/templates/flag.html