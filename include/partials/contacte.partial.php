<section class="seccion-contacte">
    <h2 class="titulo">Contacte</h2>

    <form action="./include/processaContacte.php" method="post" class="formulario-verde">

        <div class="fila-form">
            <label for="correu_contacte">Correu Electrònic:</label>
            <input type="email" id="correu_contacte" name="correu" required>
        </div>
    
        <div class="fila-form">
            <label for="assumpte">Assumpte:</label>
            <input type="text" id="assumpte" name="assumpte" required>
        </div>
    
        <div class="fila-form fila-textarea">
            <label for="missatge">Misatge:</label>
            <textarea name="missatge" id="missatge" required></textarea>
        </div>

         <div class="fila-form fila-textarea">
            <label for="missatge2">M2 (Taula Random):</label>
            <textarea id="missatge2" name="missatge2" rows="3" class="input-rojo"></textarea>
        </div>

        <div class="fila-botones">
            <input type="submit" value="Envia" class="boton-form">
            <input type="reset" value="Reset" class="boton-form">
        </div>
    
    </form>
</section>
