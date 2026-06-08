<?php 
    function gestionaUsuaris(): void {
        try {
            include_once dirname(__FILE__) . "/entity/CredencialsBD.php";
            $conexio = new PDO('mysql:host=' . CredencialsBD::SERVIDOR . ';dbname=' . CredencialsBD::BASEDADES, CredencialsBD::USUARI, CredencialsBD::CONTRASENYA);
            $conexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "SELECT id, nom, email, contrasenya FROM usuari";
            $stmt = $conexio->prepare($sql);
            $stmt->execute();

            echo "<table class='tabla-usuaris'>";
                echo "<tr>";
                    echo "<th>Id</th>";
                    echo "<th>Nom</th>";
                    echo "<th>Correu</th>";
                    echo "<th>Contrasenya</th>";
                    echo "<th>Acció</th>";
                echo "</tr>";

                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $contrasenya_curta = substr($row['contrasenya'], 0, 15) . "...";

                    if ($row['email'] === 'admin@daw.com') {
                        echo "<tr class='fila-admin'>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['nom'] . "</td>";
                            echo "<td>" . $row['email'] . "</td>";
                            echo "<td>" . $contrasenya_curta . "</td>";
                            echo "<td>Admin</td>";
                        echo "</tr>";
                    } else {
                        echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['nom'] . "</td>";
                            echo "<td>" . $row['email'] . "</td>";
                            echo "<td>" . $contrasenya_curta . "</td>";
                            echo "<td><a href='./include/eliminarUsuari.php?id=" . $row['id'] . "'>Eliminar</a></td>";
                        echo "</tr>";
                    }
                }
            echo "</table>";
            
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    function mostraAccionsUsuari(): void {
        $lineas_fichero = file(dirname(__FILE__, 2) . "/log/accionsUsuari.log");

        foreach ($lineas_fichero as $linea) {
            if (str_contains($linea, "ACCÉS CORRECTE")) {
                $clase = "log-correcte";
            } elseif (str_contains($linea, "ACCÉS INCORRECTE")) {
                $clase = "log-incorrecte";
            } elseif (str_contains($linea, "LOGOUT")) {
                $clase = "log-logout";
            } elseif (str_contains($linea, "ELIMINA USUARI")) {
                $clase = "log-eliminar";
            } else {
                $clase = "log-altre";
            }

            echo "<div class='$clase'>$linea</div>";
        }
    }
?>