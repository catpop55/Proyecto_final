<h2>Contacte</h2>
<form action="./include/processaContacte.php" method="post">

    <div>
        <label for="correu_contacte">Correu Electrònic:</label>
        <input type="email" id="correu_contacte" name="correu" required>
    </div>
    
    <div>
        <label for="assumpte">Assumpte:</label>
        <input type="text" id="assumpte" name="assumpte" required>
    </div>
    
    <div>
        <label for="missatge">Misatge:</label>
        <textarea name="missatge" id="missatge" required></textarea>
    </div>

    <div>
        <input type="submit" value="Envia">
        <input type="reset" value="Reset">
    </div>
    
</form>