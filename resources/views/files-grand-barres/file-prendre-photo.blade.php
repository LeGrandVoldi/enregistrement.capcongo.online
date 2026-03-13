<div class="col-lg-12"  style="margin-bottom : 20px">
    <div class="header" onclick="toggleBlock2()"  style="border: 1px solid #ccc;border-radius:5px" id="clickPhoto" >Je prouve que c'est moi</div>
    <div class="file-list" id="file-list2" >
    <div style="border: 1px solid #ccc;">

            <div id="video-container">
            <video id="video" autoplay></video>
            </div>
            <div class="HoriVerCenter" style="margin-bottom : 20px">
                <span onclick="takePhoto()" class="btn btn-primary">Prendre la photo</span>
            </div>
            <div id="photo-preview">
                <p>Aperçu de la photo capturée</p>
            </div>
            <canvas id="canvas"></canvas>
            <input type="text" id="photo-data" name="photo_data" hidden>


            <p id="message"></p>
    </div>
    <!-- Ajoute plus de fichiers ici -->
    </div>
</div>