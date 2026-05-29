<section class="seccion-registre">
    <h2 class="titulo">Registre</h2>

    <form action="./include/processaRegistre.php" method="post" class="formulario-verde">

        <div class="fila-form">
            <label for="nom">Nom:</label>
            <input type="text" id="nom" name="nom" required>
        </div>
    
        <div class="fila-form">
            <label for="cognoms">Cognoms:</label>
            <input type="text" id="cognoms" name="cognoms">
        </div>
    
        <div class="fila-form">
            <label for="adreca">Adreça:</label>
            <input type="text" id="adreca" name="adreca">
        </div>
    
        <div class="fila-form">
            <label for="correu_registre">Correu Electrònic:</label>
            <input type="email" id="correu_registre" name="correu" required>
        </div>
    
        <div class="fila-form">
            <label for="password">Contrasenya:</label>
            <input type="password" id="password" name="password" required>
        </div>
    
        <div class="fila-form">
            <label for="telefon">Telèfon:</label>
            <input type="tel" id="telefon" name="telefon">
        </div>
    
        <div class="fila-form">
            <label for="donacio">Donació:</label>
            <select name="donacio" id="donacio">
                <option value="">-- Tria una opció --</option>
                <option value="10">10€</option>
                <option value="20">20€</option>
                <option value="50">50€</option>
            </select>
        </div>
    
        <div class="fila-form fila-radio">
            <span class="etiqueta-radio">Continent:</span>
            <div class="opciones-radio">
                <label><input type="radio" name="continent" value="Europa">Europa:</label>
                <label><input type="radio" name="continent" value="Asia">Àsia:</label>
                <label><input type="radio" name="continent" value="Africa">Àfrica:</label>
                <label><input type="radio" name="continent" value="America">Amèrica:</label>
                <label><input type="radio" name="continent" value="Oceania">Oceania:</label>
            </div>
        </div>
    
        <div class="fila-botones">
            <input type="submit" value="Envia" class="boton-form">
            <input type="reset" value="Reset" class="boton-form">
        </div>
    
    </form>
</section>
