# RESLVD Easy Backup – Guía de copias de seguridad y restauración

Copia de seguridad manual para **instalaciones individuales de WordPress**. Sin Bash, sin `mysqldump`, sin tarea de cron del servidor, sin registro externo y sin dependencia de nube.

## Instalación

[Ve el flujo de copia de seguridad y las capturas de pantalla](https://reslvd.com/reslvd-easy-backup/#tour-title)

1. En WordPress, abre **Plugins → Añadir nuevo plugin → Subir plugin** y elige `reslvd-easy-backup.2.0.1.zip`.
2. Activa el plugin y selecciona **Easy Backup** en la parte superior de la barra lateral de administración de WordPress.
3. Revisa la carpeta de copia de seguridad sugerida. Debe estar **fuera del directorio raíz web público** y debe ser escribible por PHP. Si WordPress no puede crear la carpeta automáticamente, introduce una ruta absoluta del servidor adecuada y haz clic en **Guardar configuración**.
4. Elige si quieres exportar solo las tablas con el prefijo de WordPress o todas las tablas de la base de datos. Puedes cambiar la dirección de correo para las notificaciones. De forma predeterminada, RESLVD Easy Backup utiliza la del administrador de WordPress. Puedes desactivar las notificaciones en Configuración.
5. Haz clic en **Crear copia** y mantén abierta la pestaña del navegador. Cuando termine la copia de seguridad, descarga el ZIP. Si se interrumpe la conexión, vuelve a abrir la página y haz clic en **Reanudar**. Si el servidor detecta una escritura interrumpida, se descarta la copia parcial y tendrás que empezar de nuevo.

## ¿Qué incluye la copia de seguridad?

- `site/`: Todos los archivos regulares y carpetas vacías **dentro de `ABSPATH`** (el directorio de instalación de WordPress).
- `database.sql.gz` contiene una exportación SQL de las tablas con el prefijo de WordPress o, si lo eliges, de todas las tablas base de la misma base de datos.
- `external-config/wp-config.php`: Se incluye además cuando el archivo de configuración de WordPress se encuentra en un directorio superior a `ABSPATH`.
- `manifest.json`: Datos básicos sobre la copia de seguridad, como la URL del sitio, la hora de creación, la versión de WordPress, el alcance de las tablas y el número de archivos.

**Importante:** Los archivos del sitio web regulares se almacenan sin compresión adicional para que el archivo pueda escribirse en pasos cortos y reintentables. El dump de SQL está comprimido con gzip y técnicamente consta de múltiples miembros estándar de gzip. Para descomprimir el exportado de la base de datos puedes usar un comando como `gzip -dc database.sql.gz > database.sql` en un sistema con gzip. Los archivos de sitio web externos fuera de `ABSPATH` (excepto el `wp-config.php` detectado externo) no están incluidos.

## Restauración manual

**Prueba la restauración primero en un entorno de pruebas o de desarrollo.** La versión 2.0.1 **no** incluye un botón para restaurar y aún no se ha verificado en entornos de producción.

1. Descomprime el ZIP en tu equipo y lee `manifest.json`. Comprueba que el archivo corresponde al sitio correcto e incluye las tablas que necesitas.
2. Antes de hacer cambios, crea otra copia de seguridad del sitio de destino y de su base de datos.
3. Copia el contenido de `site/` en el directorio de instalación de WordPress correspondiente. Si `wp-config.php` estaba un nivel por encima de ese directorio, vuelve a copiar `external-config/wp-config.php` en su ubicación original. **No lo muevas automáticamente a la raíz pública del sitio.**
4. Descomprime por completo `database.sql.gz` con un programa compatible con gzip. Importa el volcado SQL en la base de datos MySQL o MariaDB correcta con un cliente adecuado. El volcado incluye instrucciones `DROP TABLE IF EXISTS` y **reemplaza las tablas incluidas**. Si lo importas en un sitio en producción, puedes sobrescribir datos de forma irreversible.
5. Verifica las credenciales de la base de datos, el prefijo de las tablas y las URL. Si cambias de dominio, usa una herramienta de búsqueda y reemplazo compatible con datos serializados.

La base de datos de WordPress puede cambiar durante los distintos pasos de la copia de seguridad. La exportación **no es una instantánea transaccional de la base de datos**. Si las transacciones son críticas para tu sitio, activa el modo de mantenimiento o detén las escrituras y crea además una copia externa coherente del servidor.

## Requisitos y limitaciones

- WordPress 6.4+ y PHP 7.4+.
- Se requiere **PHP de 64 bits** porque se necesita soporte ZIP64 para copias más grandes.
- Se debe tener disponible la extensión PHP **zlib** para exportaciones de bases de datos en formato gzip.
- Se necesita un directorio local escribible **fuera del directorio público del sitio web** con suficiente espacio libre en almacenamiento. Los permisos de archivo reales y el acceso posible a través de alias adicionales del servidor web dependen del entorno de alojamiento.
- **Sin enlaces simbólicos** – Si se detecta uno en el directorio de instalación, se detiene el proceso para evitar que se dé por válida una copia de seguridad incompleta.
- Todavía no se exportan las vistas de la base de datos. Si la selección incluye alguna vista, se muestra un mensaje de error.
- Campos muy grandes de la base de datos, tablas enormes, límites de proxy, memoria PHP baja o listados de directorios muy grandes pueden impedir aún así la copia de seguridad, a pesar del diseño en chunks.
- Los códigos CRC de ZIP se calculan mientras se escriben. El plugin **no** realiza una verificación automática de restauración.
- Sin copias de seguridad automáticas, almacenamiento en la nube, copias de seguridad incrementales, copias de seguridad de múltiples sitios o restauración en un solo clic en la versión 2.0.1.
- Se requieren permisos administrativos (`manage_options`) para ejecutar, descargar y eliminar copias de seguridad. Se utilizan también nonces de WordPress.
- La carpeta de las copias de seguridad se conserva en el servidor tras desactivar o desinstalar el plugin. **No borres las copias a menos que tengas otra copia fuera del servidor.**

## Notas técnicas

- El plugin guarda los archivos temporales y el estado del proceso únicamente en la carpeta privada de copias de seguridad. La nueva copia solo está disponible cuando el archivo se ha escrito por completo. Después se elimina la copia anterior.
- Los datos de la copia de seguridad se escriben en tramos. Si se pierde la conexión de red, se pueden continuar las tareas recuperables. Si el plugin detecta una operación de escritura incompleta, se descarta la copia de seguridad parcial.
- El uso del disco es aproximadamente el tamaño de los archivos de WordPress sin comprimir **más** el backup de SQL y los datos del archivo temporal. Como los payloads de archivos no están comprimidos dentro del archivo ZIP, debe haber suficiente espacio libre disponible.
- Las notificaciones de éxito y error utilizan `wp_mail()`. Usa el botón **Enviar correo de prueba** para comprobar si WordPress acepta un mensaje. Un resultado exitoso no garantiza el envío en el buzón; configura un transporte SMTP confiable y revisa el filtrado de spam si el correo no llega.

## Soporte privado

RESLVD ofrece soporte solo en inglés y alemán.

Las copias de seguridad se ejecutan localmente sin conexión de soporte. Para contactar a RESLVD mediante HTTPS, abre **Easy Backup → Soporte**. Enviar un formulario de soporte envía la URL del sitio, un ID de administrador pseudónimo y los detalles de la solicitud a RESLVD. El plugin no adjunta copias de seguridad ni registros. Nunca pegues contraseñas u otros secretos en un ticket.

Incluir detalles del sistema es opcional. Abre **Mis tickets** para leer respuestas y seguir adelante, o envía un correo a [hello@reslvd.com](mailto:hello@reslvd.com). Consulta [Soporte y privacidad](https://reslvd.com/support/).

## Apoya a Easy Backup

**[¡Invítame un café o dos!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Muchas gracias ♥

## Licencia

GPL-2.0-or-later · [LICENSE.txt](../LICENSE.txt)

## Plugin Check y nombre de la carpeta del plugin

Si Plugin Check espera `reslvd-manual-backup` mientras el dominio de texto es `reslvd-easy-backup`, comprueba que has seleccionado el nuevo plugin en **Herramientas → Plugin Check**, no una copia antigua. El plugin debe estar ubicado en `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`. Desactiva el plugin antiguo e instala el ZIP actual desde **Plugins → Añadir nuevo plugin → Subir plugin**. Una vez confirmado que la nueva instalación funciona, elimina el directorio inactivo del plugin antiguo; nunca elimines el directorio de almacenamiento de respaldos privado.

Para publicar el plugin en WordPress.org, el equipo de revisión debe asignar el enlace permanente solicitado, `reslvd-easy-backup`. Un archivo ZIP no puede cambiar el enlace reservado en WordPress.org. El plugin sigue llamándose **RESLVD Easy Backup** y su dominio de texto sigue siendo `reslvd-easy-backup`.
