<div class="wrap">
    <h2>My Gmap</h2>
</div>
<div id="contentmap">
    <h3 class="title">Créez une carte :</h3>
    <form action ="?page=my-gmap/my-gmap.php&action=createmap" 
          method="post">
          <p>Titre* :<br>
          <input type="text" id="Mg-title" name="Mg-title"></p>
          <p>Latitude* :<br>
          <input type="text" id="Mg-latitude" name="Mg-latitude"></p>
          <p>Longitude* :<br>
          <input type="text" id="Mg-longitude" name="Mg-longitude"></p>
          <p>
          <input type="button" class="button button-primary" value="Enregistrer">
        </p>
        <small>* champs obligatoires</small>
    </form>
</div>