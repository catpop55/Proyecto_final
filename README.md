# Apadrina un animal

Web en PHP para apadrinar animales en peligro de extinción. Eliges los animales, los añades a un carrito y confirmas el apadrinamiento con tu cuenta. La interfaz está en valenciano.

Proyecto final de PHP del ciclo de Desarrollo de Aplicaciones Web (DAW).

<p>
  <img src="img/tigre.jpg" height="150" alt="Tigre de Sumatra">
  <img src="img/tortuga.jpg" height="150" alt="Tortuga marina">
  <img src="img/saola.jpeg" height="150" alt="Saola">
</p>

## Qué hace

- **Catálogo:** muestra los animales guardados en la base de datos, con su descripción y donación.
- **Carrito:** permite añadir animales, cambiar cantidades y eliminarlos. Se conserva al iniciar sesión.
- **Cuentas:** registro, inicio y cierre de sesión.
- **Administración:** lista y elimina usuarios, y muestra el registro de actividad.
- **Registro de actividad:** guarda en `log/` las visitas y las acciones de los usuarios, con una copia cada 10 visitas.
- **Estilos:** el usuario puede cambiar el aspecto de la web.

## Tecnologías

PHP 8, MySQL con PDO, HTML y CSS, sin frameworks. Las consultas usan sentencias preparadas y las contraseñas se guardan con bcrypt.

## Puesta en marcha

Necesitas PHP 8 y MySQL, por ejemplo con WampServer o XAMPP.

1. Clona el repositorio dentro de la carpeta pública del servidor (`www` en WampServer, `htdocs` en XAMPP).

2. Crea una base de datos y estas tablas:

   ```sql
   CREATE TABLE usuari (
     id INT AUTO_INCREMENT PRIMARY KEY,
     nom VARCHAR(100) NOT NULL,
     cognoms VARCHAR(150),
     email VARCHAR(190) NOT NULL UNIQUE,
     contrasenya VARCHAR(255) NOT NULL
   );

   CREATE TABLE animal (
     id INT AUTO_INCREMENT PRIMARY KEY,
     nomcomu VARCHAR(100) NOT NULL,
     nomcientific VARCHAR(150) NOT NULL,
     descripcio TEXT NOT NULL,
     donacio INT NOT NULL,
     imatge VARCHAR(100) NOT NULL,
     quantitat INT NOT NULL DEFAULT 0
   );

   CREATE TABLE apadrina (
     idapadrina INT NOT NULL,
     idusuari VARCHAR(190) NOT NULL,
     idanimal INT NOT NULL,
     quantitat INT NOT NULL,
     donacio INT NOT NULL,
     PRIMARY KEY (idapadrina, idanimal)
   );

   INSERT INTO animal (nomcomu, nomcientific, descripcio, donacio, imatge) VALUES
     ('Tigre', 'Panthera tigris sondaica', 'Tigre de Sumatra, en perill crític.', 20, 'tigre.jpg'),
     ('Saola', 'Pseudoryx nghetinhensis', 'Un dels mamífers més rars del món.', 10, 'saola.jpeg');
   ```

3. Pon los datos de tu base de datos en `include/entity/CredencialsBD.php` y en `include/eliminarUsuari.php`, que tiene su propia conexión.

4. Abre la carpeta del proyecto en el navegador, por ejemplo <http://localhost/Proyecto_final/>.

Para entrar en la administración, regístrate con el correo `admin@daw.com` e inicia sesión.

Es un proyecto de clase pensado para usarse en local, no para publicarlo en internet.

## Estructura

| Ruta | Contenido |
|---|---|
| `index.php` | Punto de entrada. Carga cada apartado según la URL |
| `include/partials/` | Partes de la página: cabecera, menú, formularios y carrito |
| `include/entity/` | Clases `Animal` y `CarretCompra`, y datos de conexión |
| `include/` | Funciones y procesamiento de los formularios |
| `css/` e `img/` | Estilos e imágenes |

## Autor

Catalin Mihai Pop Petrovan · [Portfolio](https://catpop55.github.io/Portfolio/)
