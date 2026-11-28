# Quedo · Documentos para revisión

## Política de tratamiento de datos

**Responsable:** Quilab.
**Domicilio informado:** Chocó, Colombia.
**Correo de atención:** somosquedo@gmail.com.
**Identificación del responsable:** [no informada].
**Versión y vigencia:** [fecha de publicación].

Quedo utiliza el nombre y el correo para gestionar cuentas y atender solicitudes. Protege las contraseñas mediante un hash. Conserva los favoritos de la cuenta web, los datos de sesión y registros de visitas, clics de contacto y seguimiento para operar el catálogo, prevenir abusos y medir el servicio. Los anfitriones proporcionan información y fotografías de sus alojamientos, WhatsApp y registro turístico para revisión y eventual publicación.

El mapa solicita permiso de ubicación cuando la persona elige **Mi ubicación**. El acceso con Google es opcional. Si se usa, Quedo recibe los datos de identidad y correo necesarios para crear o vincular la cuenta. Al abrir WhatsApp, la conversación continúa en ese servicio. El mapa utiliza OpenStreetMap.

El titular puede conocer, actualizar y rectificar sus datos, solicitar prueba de su autorización, consultar el uso dado a su información y solicitar revocatoria o supresión cuando proceda. Las solicitudes se reciben en somosquedo@gmail.com e incluyen la información necesaria para identificar al titular y atender su petición. También puede presentar quejas ante la Superintendencia de Industria y Comercio conforme al procedimiento aplicable.

**Por completar antes de publicar:** plazos o criterios de conservación por tipo de dato, proveedores que intervienen en el alojamiento y en el tratamiento, y procedimiento de atención de consultas y reclamos.

## Condiciones de uso

Quedo ofrece un catálogo de alojamientos y facilita el contacto con sus anfitriones. La consulta de fechas, el subtotal estimado y el clic a WhatsApp no confirman una reserva. El anfitrión informa la disponibilidad, el precio final, los cargos y las condiciones aplicables antes de que el huésped confirme su estancia.

Los anfitriones deben publicar información veraz, contar con derechos sobre sus fotografías y cumplir los requisitos aplicables al alojamiento. Quedo revisa las publicaciones y puede solicitar correcciones o retirar anuncios que incumplan estas condiciones. Los usuarios pueden reportar un anuncio desde su ficha y consultar los motivos de moderación a través del canal de atención.

Cada usuario es responsable de cuidar sus credenciales. Se prohíbe suplantar identidades, divulgar datos ajenos sin autorización, enviar spam o interferir con el funcionamiento del servicio. Quilab opera Quedo y atiende consultas en somosquedo@gmail.com. La fecha de vigencia se fijará al publicar estas condiciones.

## Criterios de aceptación y lanzamiento

La versión técnica `piloto-1` debe pasar por revisión antes de usarse con público real. Aplica las migraciones pendientes antes de probar el registro. Ejecuta `php tests/legal.php` con PDO SQLite en el entorno de desarrollo para verificar la aceptación y la revocación de sesiones. Las sesiones anteriores a este cambio pedirán iniciar sesión otra vez. Cambia la versión cuando cambie el contenido que se presenta al usuario.

- Presentar enlaces separados a ambos documentos junto a casillas sin marcar. Guardar la versión aceptada de cada documento y la fecha tanto en registro por correo como por Google. Verificar que un flujo de Google iniciado con una versión anterior requiera confirmación si los documentos cambian.
- Probar en un entorno de ensayo que un anfitrión no pueda leer ni editar anuncios o fotos privadas de otro y que los huéspedes no puedan usar operaciones o exportaciones de administración.
- Comprobar HTTPS, cookies seguras, confidencialidad de los archivos privados y revocación de sesiones al restablecer una contraseña. Revisar dependencias con Composer y probar la restauración de un respaldo.
- Revisar en móvil y escritorio la portada, el mapa, la ficha, el registro y el panel. Comprobar contraste, navegación por teclado, foco visible, mensajes de error y estados vacíos. Explicar en la ficha el estado de disponibilidad y mostrar con claridad cómo contactar y reportar.
