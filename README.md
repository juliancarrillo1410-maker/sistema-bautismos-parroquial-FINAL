# Sistema de Bautismos Parroquial

Aplicación web **local** para administrar los registros de bautismo de una parroquia: registrar bautizados, buscarlos, editarlos, enviarlos a la papelera y generar una vista previa imprimible del acta.

Funciona en una sola computadora con Windows 11, **sin internet** y sin inicio de sesión.

---

## ⚠️ Importante: no hay inicio de sesión

Por decisión del proyecto, el sistema **no pide usuario ni contraseña**: quien pueda usar la computadora puede ver y modificar todos los registros.

- La computadora debe mantenerse **bajo control físico de la parroquia** (oficina con llave, usuario de Windows con contraseña, bloqueo de pantalla con `Windows + L` al retirarse).
- El sistema solo acepta conexiones **desde la misma computadora** (`127.0.0.1`). Otros equipos de la red reciben un error 403 aunque intenten conectarse.
- No hay respaldos automáticos (ver [Pendientes](#pendientes)). Mientras tanto, se recomienda copiar el archivo de la base de datos a una memoria USB periódicamente, **con el sistema cerrado**.

---

## Tecnologías

| Componente | Tecnología |
|---|---|
| Backend | Laravel 13 (PHP 8.3 o superior) |
| Base de datos | SQLite (un solo archivo, sin servidor) |
| Vistas | Blade con componentes reutilizables |
| Estilos | Tailwind CSS 4, compilado con Vite |
| Interactividad | JavaScript sin librerías externas |

No se usan CDNs, fuentes de internet ni servicios en la nube: los estilos, scripts e iconos van incluidos y compilados en `public/build`.

---

## Requisitos

**Para usar el sistema (diario):** solo PHP 8.3+ con las extensiones `pdo_sqlite`, `sqlite3`, `mbstring`, `fileinfo` y `openssl`. Laragon ya incluye PHP.

**Para instalar desde el código fuente (solo una vez, con internet):** además, Composer y Node.js 20+ (Laragon incluye ambos).

### Activar extensiones en Laragon
Menú de Laragon → **PHP** → **Extensions** → marque `pdo_sqlite`, `sqlite3` y `fileinfo`. Si usa otra versión de PHP, edite `php.ini` y quite el `;` de esas líneas `extension=...`.

---

## Instalación

### Opción A — Paquete listo (recomendada para la computadora de la parroquia)
Si recibió el archivo `.zip` que ya incluye las carpetas `vendor` y `public/build`:

1. Descomprímalo en una carpeta fija, por ejemplo `C:\SistemaBautismos`.
2. Haga doble clic en **`iniciar-sistema.bat`**.

La primera vez crea automáticamente la configuración (`.env`), la clave de la aplicación y la base de datos vacía.

### Opción B — Desde el repositorio de GitHub
Con internet, Composer y Node.js instalados:

1. Clone o descargue el repositorio en una carpeta fija.
2. Haga doble clic en **`instalar.bat`**. Equivale a:
   ```bat
   composer install --no-dev --optimize-autoloader
   npm install
   npm run build
   copy .env.example .env
   php artisan key:generate
   type nul > database\database.sqlite
   php artisan migrate --force --seed
   ```
3. A partir de ese momento ya no necesita internet: use **`iniciar-sistema.bat`**.

---

## Uso diario

### Iniciar
Doble clic en **`iniciar-sistema.bat`**. Se abre una ventana negra y, a los dos segundos, el navegador en **http://127.0.0.1:8000**.

> Si el navegador no se abre solo, escriba esa dirección manualmente. Puede guardarla en favoritos o crear un acceso directo del `.bat` en el escritorio (clic derecho → *Enviar a* → *Escritorio*).

### Detener
Cierre la ventana negra (o pulse `Ctrl + C` dentro de ella y responda `S`). Al cerrarla, el sistema deja de estar disponible; los datos ya guardados no se pierden.

### Limitaciones del método de inicio
- Usa el servidor integrado de PHP (`php artisan serve`), pensado para un solo usuario: perfecto para este caso, pero no debe exponerse a la red.
- La ventana negra debe permanecer abierta mientras se usa el sistema.
- Si el puerto 8000 está ocupado por otro programa, el servidor no iniciará; cierre el otro programa o cambie `8000` por otro número en `iniciar-sistema.bat`.
- Si mueve la carpeta del sistema a otra ubicación, seguirá funcionando igual (todas las rutas son relativas).

---

## Funciones principales

| Sección | Qué permite |
|---|---|
| **Inicio** | Total de bautizados activos, buscador rápido por nombre (al elegir un resultado abre la ficha) y botón para registrar. |
| **Bautizados** | Tabla paginada y ordenable. Filtros combinables por nombre, rango de fechas, libro, página y acta. Casillas para seleccionar registros (también en páginas distintas) e **imprimir varias actas a la vez**. |
| **Registrar bautizado** | Formulario en 5 secciones. Se pueden agregar y quitar padrinos libremente. |
| **Ficha** | Todos los datos del bautizado, sus padrinos y el botón **GENERAR ACTA**. |
| **Papelera** | Registros eliminados. Se conservan indefinidamente hasta restaurarlos o eliminarlos definitivamente. |
| **Configuración** | Nombre de la parroquia, nombre visible del sistema y logotipo (PNG/JPG/WEBP, máx. 2 MB). |

- **Búsqueda por nombre:** no distingue mayúsculas ni acentos (“jose nunez” encuentra “José Núñez”).
- **Posibles duplicados:** antes de guardar se buscan registros con el mismo libro/página/acta, o con el mismo nombre y la misma fecha, o el mismo nombre y la misma madre (incluidos los de la papelera). Si hay coincidencias se muestra una advertencia con los registros y el botón **“Guardar de todos modos”**. Nunca se bloquea el guardado.
- **Eliminar:** envía a la papelera (el registro y sus padrinos se conservan). **Eliminar definitivamente** solo es posible desde la papelera y pide confirmación.

### Imprimir varias actas a la vez
En **Bautizados**, marque la casilla de cada registro (la casilla del encabezado marca toda la página). La selección se conserva al cambiar de página o de filtro mientras la pestaña siga abierta. Pulse **Imprimir N actas**: se abre un solo documento con un acta por hoja y se imprime todo con un solo clic. Máximo 100 actas por impresión; los registros que estén en la papelera se omiten con un aviso.

### Acta de bautismo
Desde la ficha, **GENERAR ACTA** abre una vista de impresión independiente que se construye **cada vez** con los datos actuales del registro. El botón **Imprimir** usa el diálogo de impresión del navegador (donde también puede elegirse *Guardar como PDF*). La barra superior no aparece en papel.

El acta usa el **Certificado de Bautismo** de la parroquia (Diócesis de Tepic, El Señor de la Misericordia), adaptado del certificado de Confirmación que entregó la parroquia. Se imprime en **media carta** (5.5 × 8.5 in). En el diálogo de impresión elija ese tamaño de papel, escala 100 % y sin encabezados ni pies de página del navegador.

El renglón **«De manos de»** muestra el sacerdote capturado en el registro. Si el registro no lo tiene (por ejemplo, registros antiguos), queda en blanco para llenarse a mano.

---

## Dónde se guardan los datos

| Qué | Ubicación |
|---|---|
| Base de datos (todos los registros) | `database\database.sqlite` |
| Logotipo cargado | `storage\app\private\identidad\` |
| Configuración y clave de la aplicación | `.env` |
| Registro de errores | `storage\logs\laravel.log` |

Para usar otra ubicación para la base de datos, agregue en `.env`: `DB_DATABASE=C:\ruta\completa\bautismos.sqlite`.

**Copia manual de seguridad:** cierre el sistema y copie `database\database.sqlite`, `.env` y `storage\app\private`. Para recuperar, coloque esos archivos de nuevo en su lugar.

---

## Personalizar el acta

Todo se controla desde `config\acta.php`, sin tocar las vistas:

| Qué | Clave |
|---|---|
| Plantilla (`bautismo`, `posicionada` o `provisional`) | `plantilla` |
| Tamaño de papel (`'139.7mm 215.9mm'` = media carta, `'letter'` = carta) | `papel.tamano` |
| Márgenes (aumentar si la impresora recorta el marco) | `margenes` |
| Título, diócesis, nombre del templo, cita bíblica, leyenda y firma | `encabezado` |
| Logotipo y paloma de fondo (rutas dentro de `public\`) | `encabezado.logo`, `encabezado.marca_agua` |

Las imágenes del acta están en `public\actas\` (`logo-parroquia.png` y `paloma.png`) y **no se suben a GitHub**. Si faltan, el acta usa el logotipo cargado en *Configuración* y no muestra la paloma. Para mejor calidad de impresión, reemplace `logo-parroquia.png` por la fotografía original en alta resolución, con el mismo nombre.

Las medidas finas del diseño (tamaños de letra, separación de renglones) están en `resources\css\acta.css`, sección «Certificado de bautismo». Después de modificarlas hay que ejecutar `npm run build`.

Datos disponibles para las plantillas: `nombre_completo`, `nombres`, `apellido_paterno`, `apellido_materno`, `nombre_padre`, `nombre_madre`, `padrinos` (lista), `padrinos_texto`, `fecha`, `fecha_larga`, `dia`, `mes`, `anio`, `lugar_bautismo`, `parroquia`, `sacerdote`, `libro`, `pagina`, `acta`.

---

## Actualizar el sistema

1. Cierre el sistema.
2. Haga una copia de `database\database.sqlite` y `.env`.
3. Reemplace los archivos del programa (o `git pull`), **sin borrar** `database\database.sqlite`, `.env` ni `storage`.
4. Si recibió código fuente sin `vendor`/`public\build`, ejecute `instalar.bat`.
5. Inicie con `iniciar-sistema.bat`: aplica automáticamente los cambios pendientes de la base de datos sin borrar información.

---

## Desarrollo y pruebas

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
npm run build          # o: npm run dev  (recarga automática)
php artisan serve --host=127.0.0.1
php artisan test       # pruebas automatizadas (usan una base en memoria)
```

**Datos de demostración:** `php artisan db:seed --class=DatosDemoSeeder` agrega 40 bautizados **ficticios**. Úselo solo en una copia de prueba, nunca en la base real.

### Estructura
```
app/
  Http/Controllers/   Dashboard, Bautismo, Papelera, Acta, Configuracion
  Http/Requests/      Validaciones (BautismoRequest, FiltroBautismosRequest, ConfiguracionRequest)
  Http/Middleware/    SoloEquipoLocal (rechaza conexiones que no vienen de esta PC)
  Models/             Bautismo (soft deletes), Padrino, Configuracion
  Services/           DetectorDuplicados, RegistroBautismos, DatosActa
  Support/            Texto (normalización), EstiloActa (CSS de impresión)
config/acta.php       Papel, márgenes, tipografía y posiciones del acta
resources/views/      components/, bautismos/, papelera/, configuracion/, actas/
tests/Feature/        Pruebas automatizadas (Feature y Unit)
```

---

## Git y GitHub

El repositorio contiene **solo código**. El `.gitignore` excluye la base de datos (`*.sqlite`), `.env`, logotipos subidos, actas escaneadas, PDFs, respaldos, `vendor` y `node_modules`.

Antes de cada `git push`, compruebe que no se va a subir nada privado:
```bash
git status
git ls-files | findstr /i "sqlite .env actas respaldo"
```
(la segunda línea solo debe mostrar `.env.example`).

### Subir a un repositorio privado por primera vez
1. En https://github.com/new cree el repositorio `sistema-bautismos-parroquial`, marque **Private** y **no** agregue README ni `.gitignore`.
2. En la carpeta del proyecto:
   ```bash
   git remote add origin https://github.com/SU-USUARIO/sistema-bautismos-parroquial.git
   git branch -M main
   git push -u origin main
   ```
   Con GitHub CLI: `gh auth login` y luego `gh repo create sistema-bautismos-parroquial --private --source=. --push`.

---

## Pendientes

- **Cita bíblica del acta:** se usa Gálatas 3,27 en lugar de la cita de Confirmación (Hechos 1,8); la parroquia puede cambiarla en `config\acta.php`.
- **Respaldos:** no implementados en esta versión (decisión del proyecto). El acceso a datos está centralizado en un solo archivo SQLite configurable, por lo que un módulo de respaldo puede agregarse después sin cambiar la arquitectura.
- **Campos adicionales** (fecha y lugar de nacimiento, abuelos): no incluidos en esta versión; pueden agregarse con una migración nueva si la parroquia los requiere.
