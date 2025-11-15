# Julieta Mails

**Customizador visual profesional para templates de emails de WooCommerce**

## Descripción

Julieta Mails es un plugin de WordPress que permite personalizar completamente el diseño de los emails de WooCommerce de forma visual e intuitiva. Crea emails super profesionales sin necesidad de escribir código.

## Características

### 🎨 Personalización Visual Completa
- **Colores**: Personaliza todos los colores (primario, secundario, fondo, texto, títulos, botones)
- **Tipografía**: Selecciona fuentes para el cuerpo y títulos
- **Marca**: Añade tu logo y elementos de identidad corporativa
- **Estructura**: Ajusta el ancho, espaciado, bordes y diseño general

### 📧 Tipos de Email Soportados
- Nuevo Pedido
- Pedido Cancelado
- Pedido Fallido
- Pedido en Espera
- Pedido en Proceso
- Pedido Completado
- Pedido Reembolsado
- Factura del Cliente
- Nota del Cliente
- Restablecer Contraseña
- Nueva Cuenta

### 👁️ Vista Previa en Vivo
- Visualiza los cambios en tiempo real
- Vista previa de diferentes tipos de email
- Interfaz responsive

### ⚙️ Opciones Avanzadas
- CSS personalizado para usuarios avanzados
- Exportar/Importar configuraciones
- Restablecer a valores por defecto

## Instalación

1. Sube la carpeta `julietamails` al directorio `/wp-content/plugins/`
2. Activa el plugin desde el menú 'Plugins' en WordPress
3. Ve a **Julieta Mails** en el menú de administración
4. Configura tus opciones de personalización

## Requisitos

- WordPress 5.8 o superior
- WooCommerce 5.0 o superior
- PHP 7.4 o superior

## Uso

### Configuración Básica

1. **Colores**: Define tu paleta de colores corporativos
   - Color primario (usado en header y botones)
   - Color secundario (usado en footer)
   - Colores de texto y títulos

2. **Tipografía**: Selecciona las fuentes que mejor representen tu marca
   - Fuente principal para el cuerpo del texto
   - Fuente para títulos y encabezados
   - Tamaño de fuente base

3. **Marca**: Añade elementos de tu identidad corporativa
   - Logo (se mostrará en el header)
   - Ancho del logo
   - Textos personalizados

4. **Estructura**: Ajusta el diseño general
   - Ancho del email
   - Espaciado interno
   - Radio de bordes

5. **Contenido**: Personaliza textos
   - Texto del header
   - Texto del footer (información de contacto, dirección, etc)

### Configuración Avanzada

Para usuarios con conocimientos técnicos, puedes añadir CSS personalizado en la pestaña **Avanzado**.

### Vista Previa

Haz clic en **Ver Vista Previa** para ver cómo quedarán tus emails. Puedes seleccionar diferentes tipos de email para previsualizar.

### Exportar/Importar

- **Exportar**: Guarda tu configuración actual en un archivo JSON
- **Importar**: Carga una configuración previamente exportada
- **Restablecer**: Vuelve a los valores por defecto

## Estructura de Archivos

```
julietamails/
├── julietamails.php           # Archivo principal del plugin
├── README.md                   # Documentación
├── includes/                   # Clases principales
│   ├── class-email-customizer.php
│   └── class-template-manager.php
├── admin/                      # Interfaz de administración
│   ├── class-admin-interface.php
│   ├── class-settings-page.php
│   └── views/
│       ├── settings-page.php
│       └── preview-page.php
├── assets/                     # Recursos estáticos
│   ├── css/
│   │   └── admin.css
│   ├── js/
│   │   └── admin.js
│   └── images/
└── templates/                  # Templates de email
    └── sample-preview.php
```

## Desarrollo

### Hooks Disponibles

El plugin utiliza los siguientes hooks de WooCommerce:

- `woocommerce_email_styles` - Aplicar estilos personalizados
- `woocommerce_email_header` - Modificar el header del email
- `woocommerce_email_footer` - Modificar el footer del email

### Filtros Personalizados

```php
// Modificar la configuración antes de guardar
add_filter('julietamails_save_settings', function($settings) {
    // Tu código aquí
    return $settings;
});
```

## Compatibilidad

Este plugin es compatible con:
- WordPress 5.8+
- WooCommerce 5.0+
- PHP 7.4+
- Todos los themes de WordPress
- Plugins de email populares

## Soporte

Para reportar bugs o solicitar nuevas características, por favor abre un issue en el repositorio del proyecto.

## Changelog

### 1.0.0
- Versión inicial
- Personalización completa de colores
- Personalización de tipografía
- Carga de logo personalizado
- Textos personalizables de header y footer
- Vista previa en vivo
- Exportar/Importar configuraciones
- CSS personalizado

## Créditos

Desarrollado por Julieta

## Licencia

GPL v2 or later

## Capturas de Pantalla

1. Interfaz principal de configuración
2. Personalización de colores
3. Personalización de tipografía
4. Vista previa en vivo
5. Configuración de marca

## FAQ

**¿Necesito conocimientos de programación?**
No, la interfaz es completamente visual. Sin embargo, usuarios avanzados pueden añadir CSS personalizado.

**¿Los cambios afectan a todos los tipos de emails?**
Sí, la configuración se aplica a todos los emails de WooCommerce.

**¿Puedo volver a los emails originales de WooCommerce?**
Sí, simplemente desactiva el plugin o usa la opción "Restablecer Valores".

**¿Es compatible con mi theme?**
Sí, el plugin funciona independientemente del theme que uses.

**¿Puedo usar mi propio logo?**
Sí, puedes subir tu logo desde la sección de Marca.
