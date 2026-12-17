# RESLVD Easy Backup – Copia de seguridad y restauración

Antes de actualizar, guarda los archivos y la base de datos de WordPress en un solo ZIP en tu computadora o servidor.

[Ver el recorrido de 20 segundos](https://reslvd.com/reslvd-easy-backup/#tour-title)

## Configuración inicial

1. Instala **RESLVD Easy Backup** desde el directorio de WordPress o sube `reslvd-easy-backup.2.1.2.zip` en **Plugins → Agregar nuevo plugin → Subir plugin**. Activa el plugin.
2. Abre **Easy Backup → Configuración**. Para guardar copias en el servidor, deja activada la opción **Elegir automáticamente la carpeta de copias de seguridad**. Si prefieres elegir la ruta, desactívala e indica en **Carpeta de copias** una carpeta privada con permisos de escritura fuera de WordPress y de la raíz web pública.
3. En **Tablas de la base de datos** suele bastar con **Con prefijo de WordPress**. La opción **Todas las tablas** incluye también tablas de otras aplicaciones. Al importar la copia, esas tablas también se reemplazan.
4. ¿Quieres recibir avisos? Comprueba la dirección y activa las notificaciones. **Enviar correo de prueba** te permite comprobar el envío sin guardar cambios.
5. Haz clic en **Guardar configuración**.

## Guardar ZIP en la computadora

**Easy Backup → Copias de seguridad → Guardar ZIP en la computadora**. Deja esta pestaña abierta y espera a que termine la copia antes de editar el sitio. Guarda el ZIP sin cifrar en un lugar seguro.

Usa HTTPS y un navegador actualizado. Sin acceso directo a los archivos, el navegador puede almacenar temporalmente hasta 256 MiB. Para copias más grandes, usa un navegador con acceso directo o guarda el ZIP en el servidor.

## ZIP en tu servidor

1. Abre **Easy Backup → Copias de seguridad**. Revisa qué se incluye en **Haz una copia de tu sitio**.
2. Haz clic en **Crear copia**. Deja la pestaña abierta y evita editar el sitio hasta que termine la copia.
3. Haz clic en **Descargar copia**. Más tarde puedes usar **Última copia → Descargar ZIP**.
4. Guarda una copia en un lugar seguro fuera del servidor. El ZIP puede contener credenciales y datos personales.

**¿Se interrumpió la conexión?** Vuelve a abrir Easy Backup y haz clic en **Reanudar**. Si se interrumpió la escritura, quizá debas iniciar otra copia.

**Cancelar** descarta la copia en curso. **Eliminar** elimina el ZIP terminado del servidor. Las descargas se conservan.

## Contenido del ZIP

- `site/` contiene los archivos normales y todas las carpetas de `ABSPATH`, incluso las vacías.
- `database.sql.gz` contiene las tablas seleccionadas en una exportación SQL comprimida.
- `manifest.json` indica el sitio, la fecha, la versión de WordPress, el alcance y el número de archivos.
- `external-config/wp-config.php` se incluye si la configuración está un nivel por encima de `ABSPATH`. Se excluyen los demás archivos externos.

## Restaurar el sitio manualmente

**Haz primero una prueba en otra instalación.**

**Antes de importar, guarda una copia de los archivos y de la base de datos de destino.** La importación usa `DROP TABLE IF EXISTS` para sustituir las tablas del mismo nombre. Puedes perder los datos más recientes de forma irreversible.

1. Descomprime el ZIP. Comprueba el sitio, la fecha y el alcance en `manifest.json`.
2. Copia el contenido de `site/` al directorio de WordPress. Si `wp-config.php` estaba un nivel más arriba, vuelve a colocar `external-config/wp-config.php` allí.
3. Descomprime **todos** los flujos gzip de `database.sql.gz`. En una carpeta vacía usa `gzip -dc database.sql.gz > database.sql`.
4. Verifica la **base de datos de destino**. Importa el archivo SQL con un cliente MySQL o MariaDB.
5. Revisa las credenciales y el prefijo de tablas en `wp-config.php`. Comprueba las URL del sitio. Si cambias de dominio, usa una herramienta de búsqueda y reemplazo que respete los datos serializados.
6. Inicia sesión. Revisa páginas, entradas, imágenes y funciones principales.

## Requisitos y límites

- WordPress 6.4 o posterior en un solo sitio, PHP de 64 bits desde la versión 7.4 y zlib con `gzencode()`. Los archivos grandes usan ZIP64.
- **ZIP en tu servidor** — Carpeta privada con permiso de escritura. En Unix debe admitir `0700`. Comprueba que ningún alias del servidor web permita el acceso público.
- Permisos de administración (`manage_options`). Los nonces de WordPress también protegen las solicitudes. **Guardar ZIP en la computadora** (`install_plugins`).
- La versión gratuita crea copias completas manuales. No incluye programación, copias incrementales, nube ni multisitio.
- Los enlaces simbólicos y las vistas seleccionadas detienen la copia. Las tablas, los campos o las carpetas muy grandes pueden superar los límites de memoria o tiempo.
- La carpeta se conserva al desinstalar el plugin. Guarda una copia externa antes de eliminarla.

## Notas técnicas

**ZIP en tu servidor** · **Espacio.** Cuenta con los archivos sin comprimir, la exportación SQL en gzip, los archivos temporales y la copia anterior.

**ZIP en tu servidor** · **Proceso.** La copia se realiza por etapas sin Bash, `mysqldump` ni cron. Los archivos temporales se guardan en la carpeta privada. El identificador de la tarea en curso no se exporta.

**Coherencia.** Las tablas se leen una a una. Los pedidos nuevos pueden cambiar los datos. Si hace falta, pausa las escrituras y crea otra copia coherente del servidor. Las sumas CRC del ZIP no sustituyen una prueba de restauración.

**Correo.** Que `wp_mail()` acepte el mensaje no garantiza su entrega. Revisa la dirección, el correo no deseado y la configuración SMTP.

## Soporte

Soporte solo en inglés y alemán.

Abre **Easy Backup → Soporte** o escribe a [hello@reslvd.com](mailto:hello@reslvd.com). Lee las respuestas en **Mis tickets**.

El formulario envía a RESLVD por HTTPS la URL del sitio, un identificador seudónimo de cuenta y los datos del ticket. RESLVD verifica la solicitud con tu sitio. Las versiones del plugin, WordPress y PHP y el estado de zlib son opcionales. Las copias no requieren conexión con el soporte.

No se adjuntan copias ni registros. No envíes contraseñas, registros ni archivos privados. [Soporte y privacidad](https://reslvd.com/support/)

## Apoya a Easy Backup

**[¡Invítame un café o dos!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** ¡Muchas gracias! ♥

## Licencia

GPL-2.0-or-later · [Texto de la licencia](../LICENSE.txt)

## Plugin Check detecta el nombre de carpeta anterior

Si Plugin Check espera `reslvd-manual-backup`, selecciona la instalación actual en **Herramientas → Plugin Check**. La ruta correcta es `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`.

Desactiva la versión anterior e instala el ZIP actual. Compruébalo antes de eliminar la carpeta antigua del plugin. **Conserva la carpeta privada de copias.**

El nombre es **RESLVD Easy Backup** y el dominio de texto es `reslvd-easy-backup`. El equipo de WordPress.org asigna el nombre del directorio. Renombrar el ZIP no lo cambia.
