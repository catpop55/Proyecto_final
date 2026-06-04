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

        <div class="fila-form">
            <label for="animal_apadrinar">Animal a apadrinar:</label>
            <select name="animal_apadrinar" id="animal_apadrinar">
                <option value="">-- Tria una opció ---</option>
                <option value="gorila">Goril.la</option>
                <option value="tortuga">Tortuga</option>
                <option value="tigre">Tigre</option>
                <option value="linx">Linx</option>
                <option value="saola">Saola</option>
            </select>
        </div>
    
        <div class="fila-form fila-radio">
            
            <div class="opciones-radio">
                <label><input type="radio" name="continent" value="Europa">Europa:</label>
                <label><input type="radio" name="continent" value="Asia">Àsia:</label>
                <label><input type="radio" name="continent" value="Africa">Àfrica:</label>
                <label><input type="radio" name="continent" value="America">Amèrica:</label>
                <label><input type="radio" name="continent" value="Oceania">Oceania:</label>
            </div>
        </div>

        <div class="fila-form fila-radio">
            <span class="etiqueta-radio">Estils Registre:</span>
            <div class="opciones-radio">
                <label><input type="radio" name="estil_registre" value="roig">Roig</label>
                <label><input type="radio" name="estil_registre" value="marro">Marró</label>
            </div>
        </div>

        <div class="fila-form">
            <label for="puntuacio_num">Puntua la pàgina (1-5):</label>
            <div style="display:flex; align-items: center; gap: 10px; width: 65%;">
                <input type="number" id="puntuacio_num" name="puntuacio_num" min="1" max="5" style="width: 50px;" required>
                <input type="range" id="puntuacio_range" name="puntuacio_range" min="1" max="50" value="1" style="flex-grow: 1;">
            </div>
        </div>

        <div class="fila-form fila-radio">
            <span class="etiqueta-radio">Animal del mes en perill:</span>
            <div class="opciones-radio" style="display: flex; flex-direction: column; align-items: flex-start;">
                <label><input type="checkbox" name="animal_perill[]" value="Elefant africà de bosc"> Elefant Africà del bosc</label>
                <label><input type="checkbox" name="animal_perill[]" value="Lleopard d'Amur"> Lleopard d'Amur</label>
                <label><input type="checkbox" name="animal_perill[]" value="Marsopa de Califòrnia"> Marsopa de Califòrnia</label>
                <label><input type="checkbox" name="animal_perill[]" value="Mussol de Blewitt"> Mussol de Blewitt</label>
                <label><input type="checkbox" name="animal_perill[]" value="Pangolí Malai"> Pangolí Malai</label>
                <label><input type="checkbox" name="animal_perill[]" value="Saolà"> Saolà</label>
            </div>
        </div>
    
        <div class="fila-botones">
            <input type="submit" value="Envia" class="boton-form">
            <input type="reset" value="Reset" class="boton-form">
        </div>
    
    </form>
</section>
