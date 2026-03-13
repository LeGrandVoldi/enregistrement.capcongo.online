<style>
    #video, #photo-preview {
      width: 300px;
      height: 400px;
      border: 2px dashed #ccc;
      background-color: #f9f9f9;
      margin: 20px auto;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    #canvas {
      display: none;
    }
    input[type="hidden"] {
      display: none;
    }
    h3{
        text-align: center;
        font-family: serif
    }
  </style>

<div id="bloc_photo" class="HoriVerCenter transition bloc_gen">
    <div id="mon_bloc_condition" class="mon_bloc_gen">
        <svg id="fermerModifSA" onclick="fermerFilesPP()"  xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24"><path class="fermer" fill="#34495E" d="M19.1 4.9C15.2 1 8.8 1 4.9 4.9S1 15.2 4.9 19.1s10.2 3.9 14.1 0s4-10.3.1-14.2m-4.3 11.3L12 13.4l-2.8 2.8l-1.4-1.4l2.8-2.8l-2.8-2.8l1.4-1.4l2.8 2.8l2.8-2.8l1.4 1.4l-2.8 2.8l2.8 2.8z"/></svg>
        <div id="contenaire_condition" class="contenaire_gen">
            <h3>Prendre une Photo Passport</h3>

            <div id="video-container">
              <video id="video" autoplay></video>
            </div>
            <div class="HoriVerCenter">
                <button onclick="takePhoto()" class="btn btn-primary">Prendre la photo</button>
            </div>

            <div id="photo-preview">
              <p>Aperçu de la photo capturée</p>
            </div>
            
            <canvas id="canvas"></canvas>

            
            <p id="message"></p>
        </div>
    </div>     
 </div>