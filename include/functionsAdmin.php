<?php 
    function gestionaUsuaris(): void {
        try {
            $conexio = new PDO('mysql:host=localhost;dbname=projectePHPCatalin', 'root', 'root');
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
?>