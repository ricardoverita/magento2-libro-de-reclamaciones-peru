# Vera_LibroReclamaciones

## Licencia y contacto

Este módulo se distribuye bajo la licencia [MIT](LICENSE). Puede utilizarse, modificarse y distribuirse libremente para proyectos sin fines de lucro o comerciales, conservando el aviso de copyright y la licencia.

- GitHub: [github.com/ricardoverita](https://github.com/ricardoverita)
- LinkedIn: [linkedin.com/in/ricardo-vera](https://www.linkedin.com/in/ricardo-vera/)

Módulo de Libro de Reclamaciones virtual para Magento 2.4, basado en el formato oficial peruano.

## Características

- Formulario de Libro de Reclamaciones.
- Registro de quejas y reclamos.
- Número correlativo de solicitud.
- Confirmación por correo electrónico.
- Administración de reclamos desde Magento.
- Exportación de registros.
- Configuración desde el panel administrativo.
- Compatibilidad con múltiples tiendas.
- Prefill de datos para clientes logueados, con campos editables.
- Estados de seguimiento: Nuevo, En revisión, Respondido y Cerrado.
- Exportación CSV, PDF e impresión.
- Enlace opcional en el footer de la tienda.

## Compatibilidad

- Magento Open Source o Adobe Commerce 2.4.x.
- PHP 7.4 o superior, según la versión soportada por la instalación de Magento.
- MySQL o MariaDB compatible con la versión instalada de Magento.
- Compatible con múltiples websites, stores y store views.
- Requiere que Magento tenga configurado correctamente el envío de correos electrónicos.

## Instalación manual

1. Copiar la carpeta `app/code/Vera/LibroReclamaciones` dentro de la raíz de Magento.
2. Ejecutar los comandos:

```bash
bin/magento module:enable Vera_LibroReclamaciones
bin/magento setup:upgrade
bin/magento cache:flush
```

3. En modo producción, ejecutar también:

```bash
bin/magento setup:di:compile
bin/magento setup:static-content:deploy -f
```

## Configuración

Ir a `Stores > Configuration > Vera > Libro de Reclamaciones` y configurar:

- Activar o desactivar el Libro de Reclamaciones.
- Mostrar u ocultar el enlace en el footer.
- Razón social o nombre del proveedor.
- RUC y domicilio del establecimiento.
- Envío de constancia al cliente.
- Notificación al administrador.
- Correo destinatario de notificaciones.
- Identidad del remitente.
- Plazo de respuesta configurado.

El formulario estará disponible en `/libro-de-reclamaciones` cuando el módulo esté activado.

## Preguntas frecuentes

### ¿El cliente debe estar registrado?

No. El formulario puede ser utilizado por invitados y clientes registrados.

### ¿Qué ocurre si el cliente está logueado?

Se cargan automáticamente sus nombres, apellidos, correo, documento, teléfono y domicilio cuando están disponibles. El cliente puede modificar esos datos antes de enviar el registro.

### ¿Dónde se administran los registros?

En `Reports > Libro de Reclamaciones > Registros`.

### ¿Qué formatos de exportación están disponibles?

La grilla permite exportar CSV. Cada registro permite descargar PDF o imprimirlo.

### ¿El correo electrónico se puede desactivar?

Sí. El envío de constancia al cliente y la notificación al administrador se controlan desde la configuración del módulo.

### ¿El módulo incluye el formato peruano?

Sí. El formulario está basado en el formato oficial peruano del Libro de Reclamaciones. El comercio debe completar correctamente sus datos y validar sus obligaciones aplicables.

## Licencia

Este proyecto se distribuye bajo la licencia [MIT](LICENSE). Se permite el uso, copia, modificación, distribución y uso comercial o no comercial, conservando el aviso de copyright y la licencia.

## Soporte y versión Pro

Para consultas, soporte o propuestas de colaboración:

- GitHub: [github.com/ricardoverita](https://github.com/ricardoverita)
- LinkedIn: [linkedin.com/in/ricardo-vera](https://www.linkedin.com/in/ricardo-vera/)

La versión comunitaria incluye las funcionalidades descritas en este README. La versión Pro podrá incluir funcionalidades adicionales, como respuestas avanzadas, historial de comunicaciones, adjuntos, reportes avanzados, integración con otros canales y soporte prioritario. La disponibilidad y condiciones de la versión Pro se anunciarán posteriormente.
