<h2>Registre</h2>
<form action="./include/processaRegistre.php" method="post">

    <div>
        <label for="nom">Nom:</label>
        <input type="text" id="nom" name="nom" required>
    </div>
    
    <div>
        <label for="cognoms">Cognoms:</label>
        <input type="text" id="cognoms" name="cognoms">
    </div>
    
    <div>
        <label for="adreca">Adreça:</label>
        <input type="text" id="adreca" name="adreca">
    </div>
    
    <div>
        <label for="correu_registre">Correu Electrònic:</label>
        <input type="email" id="correu_registre" name="correu" required>
    </div>
    
    <div>
        <label for="password">Contrasenya:</label>
        <input type="password" id="password" name="password" required>
    </div>
    
    <div>
        <label for="telefon">Telèfon:</label>
        <input type="tel" id="telefon" name="telefon">
    </div>
    
    <div>
        <label for="donacio">Donació:</label>
        <select name="donacio" id="donacio">
            <option value="">-- Tria una opció --</option>
            <option value="10">10€</option>
            <option value="20">20€</option>
            <option value="50">50€</option>
        </select>
    </div>
    
    <div>
        <span>Continent:</span>
        <label><input type="radio" name="continent" value="Europa">Europa:</label>
        <label><input type="radio" name="continent" value="Asia">Àsia:</label>
        <label><input type="radio" name="continent" value="Africa">Àfrica:</label>
        <label><input type="radio" name="continent" value="America">Amèrica:</label>
        <label><input type="radio" name="continent" value="Oceania">Oceania:</label>
    </div>
    
    <div>
        <input type="submit" value="Envia">
        <input type="reset" value="Reset">
    </div>
    
</form>