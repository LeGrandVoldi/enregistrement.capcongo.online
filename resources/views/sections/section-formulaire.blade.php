<style>

        #startFilterS{
            border : solid rgba(0, 0, 0, 0.1) 1px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        h1 {
            color: #333;
            margin-top: 30px;
            margin-bottom: 30px;
            font-size: 28px;
            text-align: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .selected-metiers {
            margin-bottom: 20px;
            min-height: 50px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .selected-tag {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 25px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .selected-tag button {
            background: rgba(255, 255, 255, 0.3);
            border: none;
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .selected-tag button:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .search-container {
            position: relative;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .search-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: #667eea;
        }

        .dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 2px solid #e0e0e0;
            border-top: none;
            border-radius: 0 0 8px 8px;
            max-height: 300px;
            overflow-y: auto;
            display: none;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .dropdown.active {
            display: block;
        }

        .dropdown-group {
            padding: 8px 0;
        }

        .dropdown-group-label {
            padding: 8px 16px;
            background: #f5f5f5;
            font-weight: 600;
            color: #667eea;
            font-size: 14px;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .dropdown-item {
            padding: 12px 16px;
            cursor: pointer;
            transition: background 0.2s;
            font-size: 14px;
            color: #333;
        }

        .dropdown-item:hover {
            background: #f0f0f0;
        }

        .dropdown-item.selected {
            background: #e8eaf6;
            color: #667eea;
            font-weight: 600;
        }

        .dropdown-item.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .no-results {
            padding: 20px;
            text-align: center;
            color: #999;
        }

        #info-text {
            text-align: center;
            color: #666;
            font-size: 11px;
            margin-top: 10px;
            padding-bottom: 10px;

        }

        .counter {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
            color: #667eea;
            font-weight: 600;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #764ba2;
        }
</style>


<section class="elementor-section elementor-top-section elementor-element elementor-element-a62ae82 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="a62ae82" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;shape_divider_top&quot;:&quot;waves&quot;}">
    <div class="elementor-shape elementor-shape-top" data-negative="false">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
          <path class="elementor-shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7
          c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4
          c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"/>
        </svg>
    </div>
    <div class="elementor-container elementor-column-gap-default">
    <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-a95225d" data-id="a95225d" data-element_type="column">
            <div class="elementor-widget-wrap elementor-element-populated">
                <div class="elementor-element elementor-element-06995cb elementor-widget elementor-widget-creote-title-v1" data-id="06995cb" data-element_type="widget" data-widget_type="creote-title-v1.default">
                        <div class="elementor-widget-container">
                                <div class="title_all_box style_one  dark_color">

                                    <div class="title_sections center">
                                            <div class="title">  Je m'enregistre en tant que</div>
                                               <p>  chanteur(euse), ecrivain, acteur, operateur(trice)... </p>
                                            <div id="main1_1">
                                                <div id="m__1">
                                                    <img id="art" src="{{ asset('img/art.jpeg') }}" alt="" width="150px" height="150px" style="height : 150px">
                                                </div>

                                            </div>
                                            <section class="contact_form_box_all type_one aos-init aos-animate" data-aos="fade-up" data-aos-offset="0"
                                                data-aos-delay="0">
                                                <div class="contact_form_box_inner">
                                                    <div class="contact_form_shortcode">
                                                        <div lang="fr-FR" dir="ltr">
                                                            <form id="main1" onclick="dev()" action="/enregistrerImage" enctype="multipart/form-data" method="post" class="formulaire" >
                                                                @csrf
                                                                @method("post")
                                                                <div class="row">
                                                                    <div class="col-lg-4"><label> Nom : <br><span class="wpcf7-form-control-wrap">
                                                                                <input type="text"  class="wpcf7-form-control wpcf7-select" id="nom" name="nom" autocomplete="off">
                                                                                </span></label></div>
                                                                    <div class="col-lg-4" id="startFilter"><label> Post-nom : <br><span
                                                                                class="wpcf7-form-control-wrap">
                                                                                <input type="text" class="wpcf7-form-control wpcf7-select" id="postnom" name="postnom" autocomplete="off" >
                                                                            </span></label></div>
                                                                    <div class="col-lg-4" id="startFilter"><label> Prénom : <br><span
                                                                                class="wpcf7-form-control-wrap">
                                                                                <input type="text"  class="wpcf7-form-control wpcf7-select" id="prenom" name="prenom" autocomplete="off" >
                                                                            </span></label></div>
                                                                    <div class="col-lg-4" id="startFilter"><label> Pseudo : <br><span
                                                                                class="wpcf7-form-control-wrap">
                                                                                <input type="text"  class="wpcf7-form-control wpcf7-select" id="pseudo" name="pseudo" autocomplete="off" >
                                                                            </span></label></div>
                                                                    <div class="col-lg-4" id="startFilter"><label> Email : <br><span
                                                                                class="wpcf7-form-control-wrap">
                                                                                <input type="email" value="example@gmail.com" name="email" id="email" class="wpcf7-form-control wpcf7-select">
                                                                                </span></label></div>

                                                                <div class="col-lg-4" id="startFilter"><label> Télephone : <br><span
                                                                                class="wpcf7-form-control-wrap">
                                                                                <input type="tel" name="phone" id="phone" value="+243"  class="wpcf7-form-control wpcf7-select">
                                                                                </span></label></div>
                                                                    <div class="col-lg-4" id="startFilter"><label> Genre : <br><span
                                                                                class="wpcf7-form-control-wrap">
                                                                                <select name="genre" id="genre"  class="wpcf7-form-control wpcf7-select">
                                                                                    <option value="Homme">Homme</option>
                                                                                    <option value="Femme">Femme</option>
                                                                                    <option value="je préfère ne rien dire">je préfère ne rien dire</option>
                                                                                </select>
                                                                                </span></label></div>
                                                                    <div class="col-lg-8" id="startFilterS">
                                                                        <h1>Sélectionnez vos métiers</h1>

                                                                        <div class="selected-metiers" id="selectedMetiers"></div>

                                                                        <div class="search-container">
                                                                            <input type="hidden" name="metier" id="metierInput" value="">
                                                                            <input
                                                                                type="text"
                                                                                id="metierSearch"
                                                                                class="col-lg-8"
                                                                                placeholder="Rechercher un métier..."
                                                                                autocomplete="off"
                                                                            >
                                                                            <div class="dropdown" id="dropdown"></div>
                                                                        </div>

                                                                        <div class="counter" id="counter">0 / 3 métiers sélectionnés</div>
                                                                        <div id="info-text">Vous pouvez sélectionner jusqu'à 3 métiers</div>
                                                                    </div>
                                                                    <div class="col-lg-4" id="startFilter"><label> Coorporation : <br><span
                                                                                class="wpcf7-form-control-wrap">
                                                                                <input type="text" name="coorporation" id="coorporation"  class="wpcf7-form-control wpcf7-select" >

                                                                                </span></label></div>

                                                                    <div class="col-lg-4" id="startFilter"><label> date naissance : <br><span
                                                                                class="wpcf7-form-control-wrap">
                                                                                <input type="date" name="date" id="date"  class="wpcf7-form-control wpcf7-select" >
                                                                            </span></label></div>
                                                                    <div class="col-lg-4" id="startFilter"><label> Pourriez-vous nous dire combien d'enfants vous avez ? : <br><span
                                                                                class="wpcf7-form-control-wrap">
                                                                                <select name="enfant" id="enfant"  class="wpcf7-form-control wpcf7-select">
                                                                                    <option value="0">0</option>
                                                                                    <option value="1">1</option>
                                                                                    <option value="2">2</option>
                                                                                    <option value="3">3</option>
                                                                                    <option value="4">4</option>
                                                                                    <option value="5">5</option>
                                                                                    <option value="6">6</option>
                                                                                    <option value="7">7</option>
                                                                                    <option value="8">8</option>
                                                                                    <option value="9">9</option>
                                                                                    <option value="10">10</option>
                                                                                    <option value="11">11</option>
                                                                                    <option value="12">12</option>
                                                                                    <option value="13">13</option>
                                                                                    <option value="14">14</option>
                                                                                    <option value="15">15</option>
                                                                                    <option value="je préfère ne rien dire">je préfère ne rien dire</option>
                                                                                </select>
                                                                                </span></label></div>
                                                                   <div class="col-lg-6" id="startFilter">
                                                                        <div class="row g-2">
                                                                            <!-- Ligne 1 : Avenue et Numéro -->
                                                                            <div class="col-6">
                                                                                <label for="avenue">Avenue :</label>
                                                                                <input type="text" id="avenue" placeholder="Avenue ..." class="form-control" oninput="updateAdresse()">
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <label for="numero">Numéro :</label>
                                                                                <input type="text" id="numero" placeholder="N° ..." class="form-control" oninput="updateAdresse()">
                                                                            </div>

                                                                            <!-- Ligne 2 : Quartier et Commune -->
                                                                            <div class="col-6">
                                                                                <label for="quartier">Quartier :</label>
                                                                                <input type="text" id="quartier" placeholder="Quartier ..." class="form-control" oninput="updateAdresse()">
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <label for="commune">Commune :</label>
                                                                                <input type="text" id="commune" placeholder="Commune ..." class="form-control" oninput="updateAdresse()">
                                                                            </div>
                                                                        </div>

                                                                        <!-- Input caché pour envoyer toute l'adresse -->
                                                                        <input type="hidden" name="adresse" id="adresseInput" value="">
                                                                    </div>

                                                                    <div class="col-lg-6" id="startFilter"><label> Message : <br><span
                                                                                class="wpcf7-form-control-wrap">
                                                                                <textarea name="message" id="message" cols="30" rows="5"  class="wpcf7-form-control wpcf7-select" ></textarea>
                                                                                </span></label></div>
                                                                <style>
                                                                        #contenaire_condition , .contenaire_gen , #contenaire_art, #contenaire_artV, #attachment {
                                                                            padding : 10px ;
                                                                            overflow-y: scroll; /* activer le défilement */
                                                                            overflow-x: hidden;
                                                                            background-color: white;
                                                                            border: 1px solid #ccc;
                                                                            border-radius: 2px;
                                                                            width: 100%;
                                                                            height: 385px;

                                                                        }
                                                                        .height_{

                                                                            overflow-y: scroll; /* activer le défilement */
                                                                            overflow-x: hidden;
                                                                            background-color: white;
                                                                            border: 1px solid #ccc;
                                                                            border-radius: 2px;
                                                                            width: 100%;

                                                                        }
                                                                        /* Personnalisation de la barre de défilement pour les navigateurs basés sur WebKit (Chrome, Safari) */
                                                                        #contenaire_condition::-webkit-scrollbar,.height_::-webkit-scrollbar,#attachment::-webkit-scrollbar , .contenaire_gen::-webkit-scrollbar , #contenaire_art::-webkit-scrollbar , #contenaire_artV::-webkit-scrollbar {
                                                                            width: 2px; /* définir la largeur du scrollbar */
                                                                        }

                                                                        /* Personnalisation de la poignée du scrollbar pour les navigateurs basés sur WebKit */
                                                                        #contenaire_condition::-webkit-scrollbar-thumb ,.height_::-webkit-scrollbar-thumb,#attachment::-webkit-scrollbar-thumb , .contenaire_gen::-webkit-scrollbar-thumb , #contenaire_art::-webkit-scrollbar-thumb , #contenaire_artV::-webkit-scrollbar-thumb{
                                                                            background-color: #2E405350; /* couleur de fond de la poignée */
                                                                        }
                                                                        .py-9 {
                                                                            padding-bottom: 2.25rem;
                                                                            padding-top: 2.25rem;
                                                                        }
                                                                        .font-semibold {
                                                                            font-family: cooperhewitt-semibold-webfont, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont;
                                                                        }
                                                                        .title-border {
                                                                            width: 2.5rem;
                                                                            border-color: red;
                                                                            border-width: 10px;
                                                                        }
                                                                        hr {
                                                                            border-top-width: 1px;
                                                                            color: inherit;
                                                                            height: 0;
                                                                        }
                                                                    </style>


                                                                    <style>

                                                                    .file-container {

                                                                    border: 1px solid #ccc;
                                                                    border-radius: 10px;
                                                                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                                                                    overflow: hidden;

                                                                    }

                                                                    .header {
                                                                    background-color: #e6e9f2;
                                                                    text-align: center;
                                                                    font-weight: bold;
                                                                    cursor: pointer;
                                                                    }

                                                                    .file-list {
                                                                    max-height: 0;
                                                                    overflow: hidden;
                                                                    transition: max-height 0.5s ease-in-out;
                                                                    }

                                                                    .file-item {
                                                                    display: flex;
                                                                    justify-content: space-between;
                                                                    padding: 10px;
                                                                    border-bottom: 1px solid #ccc;
                                                                    }

                                                                    .actions button {
                                                                    background: none;
                                                                    border: none;
                                                                    font-size: 16px;
                                                                    cursor: pointer;
                                                                    }
                                                                    #les3_1,#les3_2,#les3_3,#les3_4,#les3_5,#les3_6,#les3_7{
                                                                    display: grid;
                                                                    grid-template-columns: 1fr 1fr 1fr;
                                                                    grid-template-areas: "boule_1 boule_2 boule_3";
                                                                    }
                                                                    .boule_1{
                                                                        grid-area: boule_1;
                                                                    }
                                                                    .boule_2{
                                                                        grid-area: boule_2;
                                                                    }
                                                                    .boule_3{
                                                                        grid-area: boule_3;
                                                                    }
                                                                    .annulerIdent{
                                                                        position: absolute;
                                                                        right: 10px;
                                                                        top: 10px;
                                                                    }
                                                                    #pdf_canvas{
                                                                        overflow: hidden;
                                                                    }

                                                                    .cercle_1R{
                                                                        width: 30px;
                                                                        margin : 2px ;
                                                                        height: 30px;
                                                                        background-color: #FF0B73;
                                                                        border-radius: 200px;

                                                                    }
                                                                    #pourImage{
                                                                        background-size: contain;
                                                                        background-repeat: no-repeat;
                                                                        background-position: center;
                                                                        visibility: hidden;
                                                                        width: 100vw;
                                                                    }
                                                                    .cercle_1V{
                                                                        width: 30px;
                                                                        margin : 2px ;
                                                                        height: 30px;
                                                                        background-color: #24F66A;
                                                                        border-radius: 200px;

                                                                    }
                                                                    .cercle_2{
                                                                        background-color: #248AF6;
                                                                        border-radius: 200px;
                                                                        width: 30px;
                                                                        height: 30px;
                                                                    }
                                                                    .cercle_3{
                                                                        background-color: #425B76;
                                                                        border-radius: 200px;
                                                                        width: 30px;
                                                                        height: 30px;
                                                                    }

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
                                                                        .b_3{
                                                                            width: 100%;

                                                                            display : grid;
                                                                            grid-template-columns : 0fr 5fr 5fr ;
                                                                            grid-template-areas : "b_3_1 b_3_2 b_3_3";
                                                                        }
                                                                        .b_3_1{
                                                                            grid-area : b_3_1 ;
                                                                            display : flex ;
                                                                            justify-content : left ;
                                                                            align-items : center ;
                                                                            margin-top : 20px;
                                                                        }
                                                                        .b_3_2{
                                                                            grid-area : b_3_2 ;
                                                                            display : flex ;
                                                                            justify-content : center ;
                                                                            align-items : center ;
                                                                        }
                                                                        .b_3_3{
                                                                            grid-area : b_3_3 ;
                                                                            display : flex ;
                                                                            justify-content : right ;
                                                                            align-items : center ;
                                                                            margin-top : 20px;
                                                                        }
                                                                        .part_{
                                                                            width: 100%;

                                                                            display : grid;
                                                                            grid-template-columns : 1fr 1fr ;
                                                                            grid-template-areas : "part_1 part_2 ";
                                                                        }
                                                                        .height_{
                                                                            height: 150px;

                                                                        }
                                                                    </style>
                                                                    @include('grand-barres')
                                                                    <div class="col-lg-12" style="margin-bottom : 20px" >
                                                                        <button class="btn btn-info col-lg-12">valider</button>
                                                                    </div>

                                                                    <!-- <div class="col-lg-12"> -->
                                                                        <!-- <p><label><span class="wpcf7-form-control-wrap" data-name="criteria"><input size="40" -->
                                                                                        <!-- class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" -->
                                                                                        <!-- aria-required="true" aria-invalid="false" placeholder="Référence..." -->
                                                                                        <!-- value="" type="text" name="criteria"></span><i style="top: 27px;" -->
                                                                                    <!-- class="fa fa-search"></i></label></p> -->
                                                                    <!-- </div><input style="display:none;" value="" type="text"> -->
                                                                    <!-- <div class="col-lg-12"><button type="button" class="theme-btn one" id="btnSearch" -->
                                                                            <!-- onclick="prepareDataBeforeSave(this, &quot;searchReferencielFormFK&quot;, &quot;search&quot;, null);" -->
                                                                            <!-- style="width: 100%;"><i class="fas fa-search"></i> Rechercher</button></div> -->
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </section>
                                    </div>
                            </div>
                </div>
          </div>
          <div class="elementor-element elementor-element-5337a4a elementor-widget elementor-widget-html" data-id="5337a4a" data-element_type="widget" data-widget_type="html.default">
             <div class="elementor-widget-container">
                    <div id="searchReferentiel">

                    </div>
             </div>
          </div>
         <div class="elementor-element elementor-element-2ea266e elementor-widget elementor-widget-html" data-id="2ea266e" data-element_type="widget" data-widget_type="html.default">
                <div class="elementor-widget-container">
                <div id="resultReferentiel">

                </div>
                </div>
         </div>
       </div>
    </div>

  </div>


 <script>
    function updateAdresse() {
        const avenue = document.getElementById("avenue").value.trim();
        const numero = document.getElementById("numero").value.trim();
        const quartier = document.getElementById("quartier").value.trim();
        const commune = document.getElementById("commune").value.trim();

        // Réunir toutes les valeurs dans le format d'adresse
        const fullAdresse = `Avenue ${avenue} N° ${numero}, Quartier ${quartier}, Commune ${commune}`;

        // Mettre à jour l'input caché
        document.getElementById("adresseInput").value = fullAdresse;
    }
 </script>

 <script>
        const metiers = [
            // Arts visuels
            { value: "peintre", label: "Peintre", category: "Arts visuels" },
            { value: "dessinateur", label: "Dessinateur", category: "Arts visuels" },
            { value: "illustrateur", label: "Illustrateur", category: "Arts visuels" },
            { value: "sculpteur", label: "Sculpteur", category: "Arts visuels" },
            { value: "photographe", label: "Photographe", category: "Arts visuels" },
            { value: "graphiste", label: "Graphiste", category: "Arts visuels" },
            { value: "designer", label: "Designer", category: "Arts visuels" },
            { value: "concept_artist", label: "Concept Artist", category: "Arts visuels" },
            { value: "caricaturiste", label: "Caricaturiste", category: "Arts visuels" },
            { value: "artiste_numerique", label: "Artiste numérique", category: "Arts visuels" },
            { value: "calligraphe", label: "Calligraphe", category: "Arts visuels" },
            { value: "graveur", label: "Graveur", category: "Arts visuels" },
            { value: "decorateur", label: "Décorateur", category: "Arts visuels" },
            { value: "restaurateur_art", label: "Restaurateur d'œuvres d'art", category: "Arts visuels" },
            { value: "museographe", label: "Muséographe", category: "Arts visuels" },
            { value: "conservateur_musee", label: "Conservateur de musée", category: "Arts visuels" },
            { value: "modeleur", label: "Modeleur artistique", category: "Arts visuels" },
            { value: "maquettiste", label: "Maquettiste", category: "Arts visuels" },
            { value: "coloriste", label: "Coloriste", category: "Arts visuels" },
            { value: "street_artist", label: "Street artist", category: "Arts visuels" },
            { value: "infographiste", label: "Infographiste", category: "Arts visuels" },
            { value: "animateur_2d", label: "Animateur 2D", category: "Arts visuels" },
            { value: "animateur_3d", label: "Animateur 3D", category: "Arts visuels" },
            { value: "modeleur_3d", label: "Modeleur 3D", category: "Arts visuels" },
            { value: "matte_painter", label: "Matte Painter", category: "Arts visuels" },
            { value: "storyboard_artist", label: "Storyboard Artist", category: "Arts visuels" },
            { value: "concept_designer", label: "Concept Designer", category: "Arts visuels" },
            { value: "retoucheur_photo", label: "Retoucheur photo", category: "Arts visuels" },
            { value: "typographe", label: "Typographe", category: "Arts visuels" },
            { value: "affichiste", label: "Affichiste", category: "Arts visuels" },
            { value: "directeur_artistique", label: "Directeur artistique", category: "Arts visuels" },
            { value: "designer_industriel", label: "Designer industriel", category: "Arts visuels" },
            { value: "designer_interieur", label: "Designer d'intérieur", category: "Arts visuels" },
            { value: "designer_textile", label: "Designer textile", category: "Arts visuels" },
            { value: "designer_mode", label: "Designer de mode", category: "Arts visuels" },
            { value: "bijoutier_createur", label: "Bijoutier créateur", category: "Arts visuels" },
            { value: "ceramiste", label: "Céramiste", category: "Arts visuels" },
            { value: "vitrailliste", label: "Vitrailliste", category: "Arts visuels" },
            { value: "muraliste", label: "Muraliste", category: "Arts visuels" },
            { value: "enlumineur", label: "Enlumineur", category: "Arts visuels" },
            { value: "illustrateur_scientifique", label: "Illustrateur scientifique", category: "Arts visuels" },
            { value: "illustrateur_medical", label: "Illustrateur médical", category: "Arts visuels" },
            { value: "coloriste_bd", label: "Coloriste BD", category: "Arts visuels" },
            { value: "lettreur_bd", label: "Lettreur BD", category: "Arts visuels" },
            { value: "auteur_bd", label: "Auteur de bande dessinée", category: "Arts visuels" },
            { value: "dessinateur_bd", label: "Dessinateur de bande dessinée", category: "Arts visuels" },
            { value: "restaurateur_peinture", label: "Restaurateur de peinture", category: "Arts visuels" },
            { value: "restaurateur_sculpture", label: "Restaurateur de sculpture", category: "Arts visuels" },
            { value: "artiste_mosaique", label: "Artiste mosaïste", category: "Arts visuels" },
            { value: "tapissier_art", label: "Tapissier d'art", category: "Arts visuels" },

            // Cinéma et audiovisuel
            { value: "realisateur", label: "Réalisateur", category: "Cinéma et audiovisuel" },
            { value: "scenariste", label: "Scénariste", category: "Cinéma et audiovisuel" },
            { value: "producteur", label: "Producteur", category: "Cinéma et audiovisuel" },
            { value: "acteur", label: "Acteur", category: "Cinéma et audiovisuel" },
            { value: "directeur_photographie", label: "Directeur de la photographie", category: "Cinéma et audiovisuel" },
            { value: "monteur_video", label: "Monteur vidéo", category: "Cinéma et audiovisuel" },
            { value: "ingenieur_son", label: "Ingénieur du son", category: "Cinéma et audiovisuel" },
            { value: "chef_operateur_camera", label: "Chef opérateur caméra", category: "Cinéma et audiovisuel" },
            { value: "script", label: "Script (scripte)", category: "Cinéma et audiovisuel" },
            { value: "directeur_casting", label: "Directeur de casting", category: "Cinéma et audiovisuel" },
            { value: "assistant_realisateur", label: "Assistant réalisateur", category: "Cinéma et audiovisuel" },
            { value: "chef_decorateur", label: "Chef décorateur", category: "Cinéma et audiovisuel" },
            { value: "decorateur_plateau", label: "Décorateur de plateau", category: "Cinéma et audiovisuel" },
            { value: "costumier", label: "Costumier", category: "Cinéma et audiovisuel" },
            { value: "maquilleur_cinema", label: "Maquilleur cinéma", category: "Cinéma et audiovisuel" },
            { value: "coiffeur_plateau", label: "Coiffeur de plateau", category: "Cinéma et audiovisuel" },
            { value: "superviseur_effets_speciaux", label: "Superviseur effets spéciaux", category: "Cinéma et audiovisuel" },
            { value: "technicien_effets_speciaux", label: "Technicien effets spéciaux", category: "Cinéma et audiovisuel" },
            { value: "coordinateur_cascades", label: "Coordinateur de cascades", category: "Cinéma et audiovisuel" },
            { value: "cascadeur", label: "Cascadeur", category: "Cinéma et audiovisuel" },
            { value: "directeur_artistique_cinema", label: "Directeur artistique (cinéma)", category: "Cinéma et audiovisuel" },
            { value: "storyboarder", label: "Storyboarder", category: "Cinéma et audiovisuel" },
            { value: "monteur_son", label: "Monteur son", category: "Cinéma et audiovisuel" },
            { value: "mixeur_son", label: "Mixeur son", category: "Cinéma et audiovisuel" },
            { value: "perchman", label: "Perchman (preneur de son)", category: "Cinéma et audiovisuel" },
            { value: "coloriste_cinema", label: "Coloriste cinéma", category: "Cinéma et audiovisuel" },
            { value: "etalonneur", label: "Étalonneur", category: "Cinéma et audiovisuel" },
            { value: "superviseur_vfx", label: "Superviseur VFX", category: "Cinéma et audiovisuel" },
            { value: "animateur_effets_visuels", label: "Animateur effets visuels", category: "Cinéma et audiovisuel" },
            { value: "operateur_drone", label: "Opérateur drone (cinéma)", category: "Cinéma et audiovisuel" },
            { value: "assistant_monteur", label: "Assistant monteur", category: "Cinéma et audiovisuel" },
            { value: "script_superviseur", label: "Script superviseur", category: "Cinéma et audiovisuel" },
            { value: "chef_lumiere", label: "Chef électricien / Chef lumière", category: "Cinéma et audiovisuel" },
            { value: "technicien_lumiere", label: "Technicien lumière", category: "Cinéma et audiovisuel" },
            { value: "operateur_camera", label: "Opérateur caméra", category: "Cinéma et audiovisuel" },
            { value: "steadycam_operator", label: "Steadicam Operator", category: "Cinéma et audiovisuel" },
            { value: "operateur_crane", label: "Opérateur grue / crane", category: "Cinéma et audiovisuel" },
            { value: "technicien_video", label: "Technicien vidéo", category: "Cinéma et audiovisuel" },
            { value: "assistant_son", label: "Assistant son", category: "Cinéma et audiovisuel" },
            { value: "regisseur_plateau", label: "Régisseur de plateau", category: "Cinéma et audiovisuel" },
            { value: "assistant_costumier", label: "Assistant costumier", category: "Cinéma et audiovisuel" },
            { value: "accessoiriste", label: "Accessoiriste", category: "Cinéma et audiovisuel" },
            { value: "script_editor", label: "Script editor / Correcteur de scénario", category: "Cinéma et audiovisuel" },
            { value: "coach_acteur", label: "Coach d'acteur", category: "Cinéma et audiovisuel" },
            { value: "coordinateur_postprod", label: "Coordinateur post-production", category: "Cinéma et audiovisuel" },
            { value: "technicien_postprod", label: "Technicien post-production", category: "Cinéma et audiovisuel" },
            { value: "sound_designer", label: "Sound designer", category: "Cinéma et audiovisuel" },
            { value: "compositeur_bande_son", label: "Compositeur bande son", category: "Cinéma et audiovisuel" },
            { value: "animateur_2d_3d", label: "Animateur 2D/3D pour cinéma", category: "Cinéma et audiovisuel" },
            { value: "chef_production", label: "Chef de production", category: "Cinéma et audiovisuel" },

            // Musique
            { value: "chanteur", label: "Chanteur / Chanteuse", category: "Musique" },
            { value: "musicien", label: "Musicien", category: "Musique" },
            { value: "compositeur", label: "Compositeur", category: "Musique" },
            { value: "parolier", label: "Parolier / Auteur", category: "Musique" },
            { value: "chef_orchestre", label: "Chef d'orchestre", category: "Musique" },
            { value: "arrangeur", label: "Arrangeur musical", category: "Musique" },
            { value: "producteur_musical", label: "Producteur musical", category: "Musique" },
            { value: "dj", label: "DJ", category: "Musique" },
            { value: "ing_son", label: "Ingénieur du son", category: "Musique" },
            { value: "mixeur", label: "Mixeur", category: "Musique" },
            { value: "mastering_engineer", label: "Mastering Engineer", category: "Musique" },
            { value: "sound_designer_musical", label: "Sound Designer musical", category: "Musique" },
            { value: "compositeur_film", label: "Compositeur pour film", category: "Musique" },
            { value: "compositeur_jeux_video", label: "Compositeur pour jeux vidéo", category: "Musique" },
            { value: "coach_vocal", label: "Coach vocal", category: "Musique" },
            { value: "directeur_artistique_musical", label: "Directeur artistique musical", category: "Musique" },
            { value: "instrumentiste", label: "Instrumentiste", category: "Musique" },
            { value: "choriste", label: "Choriste", category: "Musique" },
            { value: "maitre_de_choeur", label: "Maître de chœur", category: "Musique" },
            { value: "professeur_musique", label: "Professeur de musique", category: "Musique" },
            { value: "arrangeur_orchestral", label: "Arrangeur orchestral", category: "Musique" },
            { value: "compositeur_chanson", label: "Compositeur de chansons", category: "Musique" },
            { value: "technicien_studio", label: "Technicien de studio", category: "Musique" },
            { value: "luthier", label: "Luthier (fabricant d'instruments)", category: "Musique" },
            { value: "sound_engineer_live", label: "Ingénieur du son live", category: "Musique" },
            { value: "musicien_session", label: "Musicien de session", category: "Musique" },
            { value: "percussionniste", label: "Percussionniste", category: "Musique" },
            { value: "batteur", label: "Batteur", category: "Musique" },
            { value: "guitariste", label: "Guitariste", category: "Musique" },
            { value: "pianiste", label: "Pianiste", category: "Musique" },
            { value: "violoniste", label: "Violoniste", category: "Musique" },
            { value: "violoncelliste", label: "Violoncelliste", category: "Musique" },
            { value: "contrebassiste", label: "Contrebassiste", category: "Musique" },
            { value: "saxophoniste", label: "Saxophoniste", category: "Musique" },
            { value: "clarinettiste", label: "Clarinettiste", category: "Musique" },
            { value: "trompettiste", label: "Trompettiste", category: "Musique" },
            { value: "tromboniste", label: "Tromboniste", category: "Musique" },
            { value: "flutiste", label: "Flûtiste", category: "Musique" },
            { value: "harpiste", label: "Harpiste", category: "Musique" },
            { value: "compositeur_orchestre", label: "Compositeur d'orchestre", category: "Musique" },
            { value: "directeur_musical", label: "Directeur musical", category: "Musique" },
            { value: "chef_de_chorale", label: "Chef de chorale", category: "Musique" },
            { value: "compositeur_opera", label: "Compositeur d'opéra", category: "Musique" },
            { value: "compositeur_ballet", label: "Compositeur de ballet", category: "Musique" },
            { value: "sound_designer_theatre", label: "Sound designer théâtre", category: "Musique" },
            { value: "technicien_lumiere_scene", label: "Technicien lumière scène", category: "Musique" },
            { value: "musicien_orchestre", label: "Musicien d'orchestre", category: "Musique" },
            { value: "professeur_instrument", label: "Professeur d'instrument", category: "Musique" },
            { value: "coach_artistique", label: "Coach artistique musical", category: "Musique" },
            { value: "arrangeur_vocal", label: "Arrangeur vocal", category: "Musique" },

            // Spectacle (théâtre / danse)
            { value: "comédien", label: "Comédien / Acteur", category: "Spectacle (théâtre / danse)" },
            { value: "danseur", label: "Danseur / Danseuse", category: "Spectacle (théâtre / danse)" },
            { value: "chorégraphe", label: "Chorégraphe", category: "Spectacle (théâtre / danse)" },
            { value: "metteur_en_scene", label: "Metteur en scène", category: "Spectacle (théâtre / danse)" },
            { value: "regisseur_scene", label: "Régisseur de scène", category: "Spectacle (théâtre / danse)" },
            { value: "accessoiriste_scene", label: "Accessoiriste de scène", category: "Spectacle (théâtre / danse)" },
            { value: "costumier_scene", label: "Costumier de scène", category: "Spectacle (théâtre / danse)" },
            { value: "maquilleur_scene", label: "Maquilleur de scène", category: "Spectacle (théâtre / danse)" },
            { value: "coach_vocal_scene", label: "Coach vocal", category: "Spectacle (théâtre / danse)" },
            { value: "directeur_artistique_scene", label: "Directeur artistique scène", category: "Spectacle (théâtre / danse)" },
            { value: "technicien_lumiere", label: "Technicien lumière", category: "Spectacle (théâtre / danse)" },
            { value: "technicien_son", label: "Technicien son", category: "Spectacle (théâtre / danse)" },
            { value: "directeur_de_production", label: "Directeur de production", category: "Spectacle (théâtre / danse)" },
            { value: "scénographe", label: "Scénographe", category: "Spectacle (théâtre / danse)" },
            { value: "dramaturge", label: "Dramaturge", category: "Spectacle (théâtre / danse)" },
            { value: "assistant_mettre_en_scene", label: "Assistant metteur en scène", category: "Spectacle (théâtre / danse)" },
            { value: "compositeur_scene", label: "Compositeur pour scène", category: "Spectacle (théâtre / danse)" },
            { value: "marionnettiste", label: "Marionnettiste", category: "Spectacle (théâtre / danse)" },
            { value: "illusionniste_scene", label: "Illusionniste / Magicien de scène", category: "Spectacle (théâtre / danse)" },
            { value: "cascadeur_scene", label: "Cascadeur scène", category: "Spectacle (théâtre / danse)" },
            { value: "danseur_classique", label: "Danseur classique", category: "Spectacle (théâtre / danse)" },
            { value: "danseur_contemporain", label: "Danseur contemporain", category: "Spectacle (théâtre / danse)" },
            { value: "danseur_hiphop", label: "Danseur hip-hop / street dance", category: "Spectacle (théâtre / danse)" },
            { value: "professeur_danse", label: "Professeur de danse", category: "Spectacle (théâtre / danse)" },
            { value: "coach_danse", label: "Coach de danse", category: "Spectacle (théâtre / danse)" },
            { value: "metteur_en_scene_danse", label: "Metteur en scène danse", category: "Spectacle (théâtre / danse)" },
            { value: "assistant_choregraphe", label: "Assistant chorégraphe", category: "Spectacle (théâtre / danse)" },
            { value: "regisseur_general", label: "Régisseur général", category: "Spectacle (théâtre / danse)" },
            { value: "technicien_video_scene", label: "Technicien vidéo scène", category: "Spectacle (théâtre / danse)" },
            { value: "directeur_culturel", label: "Directeur culturel / artistique", category: "Spectacle (théâtre / danse)" },
            { value: "comedien_jeu_video", label: "Comédien voix / jeu vidéo", category: "Spectacle (théâtre / danse)" },
            { value: "comedien_doubleur", label: "Comédien doubleur", category: "Spectacle (théâtre / danse)" },
            { value: "danseur_spectacle_vivant", label: "Danseur spectacle vivant", category: "Spectacle (théâtre / danse)" },
            { value: "performeur", label: "Performeur / Performance artistique", category: "Spectacle (théâtre / danse)" },
            { value: "coach_acteur_scene", label: "Coach acteur scène", category: "Spectacle (théâtre / danse)" },
            { value: "metteur_en_scene_theatre", label: "Metteur en scène théâtre", category: "Spectacle (théâtre / danse)" },
            { value: "accessoiriste_danse", label: "Accessoiriste danse", category: "Spectacle (théâtre / danse)" },
            { value: "costumier_danse", label: "Costumier danse", category: "Spectacle (théâtre / danse)" },
            { value: "maquilleur_danse", label: "Maquilleur danse", category: "Spectacle (théâtre / danse)" },
            { value: "choregraphe_spectacle", label: "Chorégraphe spectacle", category: "Spectacle (théâtre / danse)" },
            { value: "directeur_theatre", label: "Directeur de théâtre", category: "Spectacle (théâtre / danse)" },
            { value: "directeur_festival", label: "Directeur de festival", category: "Spectacle (théâtre / danse)" },
            { value: "technicien_effets_speciaux_scene", label: "Technicien effets spéciaux scène", category: "Spectacle (théâtre / danse)" },
            { value: "responsable_decors", label: "Responsable décors", category: "Spectacle (théâtre / danse)" },
            { value: "responsable_costumes", label: "Responsable costumes", category: "Spectacle (théâtre / danse)" },
            { value: "animateur_scene", label: "Animateur de scène / Maître de cérémonie", category: "Spectacle (théâtre / danse)" },
            { value: "professeur_art_spectacle", label: "Professeur d'art du spectacle", category: "Spectacle (théâtre / danse)" },
            { value: "regisseur_lumiere_danse", label: "Régisseur lumière danse", category: "Spectacle (théâtre / danse)" },
            { value: "regisseur_son_danse", label: "Régisseur son danse", category: "Spectacle (théâtre / danse)" },
            { value: "coach_art_performance", label: "Coach artistique performance", category: "Spectacle (théâtre / danse)" },

            // Littérature
            { value: "ecrivain", label: "Écrivain / Romancier", category: "Littérature" },
            { value: "poete", label: "Poète", category: "Littérature" },
            { value: "journaliste", label: "Journaliste", category: "Littérature" },
            { value: "scenariste_litteraire", label: "Scénariste littéraire", category: "Littérature" },
            { value: "auteur_bd", label: "Auteur de bande dessinée", category: "Littérature" },
            { value: "librettiste", label: "Librettiste", category: "Littérature" },
            { value: "critique_litteraire", label: "Critique littéraire", category: "Littérature" },
            { value: "traducteur", label: "Traducteur", category: "Littérature" },
            { value: "correcteur", label: "Correcteur / Éditeur", category: "Littérature" },
            { value: "biographe", label: "Biographe", category: "Littérature" },
            { value: "romancier_historique", label: "Romancier historique", category: "Littérature" },
            { value: "romancier_science_fiction", label: "Romancier science-fiction", category: "Littérature" },
            { value: "romancier_policier", label: "Romancier policier / thriller", category: "Littérature" },
            { value: "nouvelliste", label: "Nouvelliste", category: "Littérature" },
            { value: "essayiste", label: "Essayiste", category: "Littérature" },
            { value: "auteur_enfant", label: "Auteur jeunesse / enfants", category: "Littérature" },
            { value: "dramaturge_litteraire", label: "Dramaturge", category: "Littérature" },
            { value: "professeur_litterature", label: "Professeur de littérature", category: "Littérature" },
            { value: "editeur", label: "Éditeur", category: "Littérature" },
            { value: "blogueur_litteraire", label: "Blogueur littéraire", category: "Littérature" },
            { value: "critique_bande_dessinee", label: "Critique de bande dessinée", category: "Littérature" },
            { value: "auteur_manga", label: "Auteur de manga", category: "Littérature" },
            { value: "romancier_fantastique", label: "Romancier fantastique", category: "Littérature" },
            { value: "journaliste_culture", label: "Journaliste culturel", category: "Littérature" },
            { value: "copywriter", label: "Copywriter / Rédacteur publicitaire", category: "Littérature" },
            { value: "romancier_romantique", label: "Romancier romantique", category: "Littérature" },
            { value: "blogueur_livre", label: "Blogueur livre / critique", category: "Littérature" },
            { value: "traducteur_litteraire", label: "Traducteur littéraire", category: "Littérature" },
            { value: "relecteur", label: "Relecteur / correcteur professionnel", category: "Littérature" },
            { value: "biographe_historique", label: "Biographe historique", category: "Littérature" },
            { value: "romancier_horreur", label: "Romancier horreur", category: "Littérature" },
            { value: "scenariste_serie", label: "Scénariste de série", category: "Littérature" },
            { value: "romancier_politique", label: "Romancier politique", category: "Littérature" },
            { value: "auteur_biographie", label: "Auteur de biographie", category: "Littérature" },
            { value: "romancier_autobiographique", label: "Romancier autobiographique", category: "Littérature" },
            { value: "essayiste_politique", label: "Essayiste politique", category: "Littérature" },
            { value: "critique_theatre", label: "Critique de théâtre", category: "Littérature" },
            { value: "professeur_redaction", label: "Professeur de rédaction", category: "Littérature" },
            { value: "journaliste_enquête", label: "Journaliste d'enquête", category: "Littérature" },
            { value: "romancier_adulte", label: "Romancier adulte généraliste", category: "Littérature" },
            { value: "romancier_jeunesse", label: "Romancier jeunesse", category: "Littérature" },
            { value: "romancier_fantasy", label: "Romancier fantasy", category: "Littérature" },
            { value: "auteur_scenario_bd", label: "Auteur scénario BD", category: "Littérature" },
            { value: "traducteur_bande_dessinee", label: "Traducteur bande dessinée", category: "Littérature" },
            { value: "journaliste_litteraire", label: "Journaliste littéraire", category: "Littérature" },
            { value: "conseiller_editorial", label: "Conseiller éditorial", category: "Littérature" },
            { value: "relecteur_professionnel", label: "Relecteur professionnel", category: "Littérature" },
            { value: "biographe_contemporain", label: "Biographe contemporain", category: "Littérature" },
            { value: "critique_litterature_jeunesse", label: "Critique littérature jeunesse", category: "Littérature" },
            { value: "librettiste_opera", label: "Librettiste d'opéra", category: "Littérature" },

            // Jeux vidéo
            { value: "game_designer", label: "Game Designer", category: "Jeux vidéo" },
            { value: "level_designer", label: "Level Designer", category: "Jeux vidéo" },
            { value: "programmeur_jeu", label: "Programmeur de jeu", category: "Jeux vidéo" },
            { value: "developpeur_frontend", label: "Développeur frontend jeu", category: "Jeux vidéo" },
            { value: "developpeur_backend", label: "Développeur backend jeu", category: "Jeux vidéo" },
            { value: "artiste_3d", label: "Artiste 3D / Modeleur 3D", category: "Jeux vidéo" },
            { value: "animateur_3d", label: "Animateur 3D", category: "Jeux vidéo" },
            { value: "concept_artist_jeu", label: "Concept Artist jeu", category: "Jeux vidéo" },
            { value: "sound_designer_jeu", label: "Sound Designer jeu", category: "Jeux vidéo" },
            { value: "testeur_qa", label: "Testeur QA / Game Tester", category: "Jeux vidéo" },
            { value: "level_artist", label: "Level Artist", category: "Jeux vidéo" },
            { value: "ui_ux_designer", label: "UI/UX Designer", category: "Jeux vidéo" },
            { value: "technical_artist", label: "Technical Artist", category: "Jeux vidéo" },
            { value: "game_programmer_ai", label: "Programmeur IA", category: "Jeux vidéo" },
            { value: "game_programmer_network", label: "Programmeur réseau", category: "Jeux vidéo" },
            { value: "game_programmer_graphics", label: "Programmeur graphique", category: "Jeux vidéo" },
            { value: "game_director", label: "Game Director", category: "Jeux vidéo" },
            { value: "producer_jeu", label: "Producteur de jeu", category: "Jeux vidéo" },
            { value: "writer_jeu", label: "Scénariste / Writer jeu", category: "Jeux vidéo" },
            { value: "qa_lead", label: "QA Lead / Responsable Test", category: "Jeux vidéo" },
            { value: "game_ui_designer", label: "Game UI Designer", category: "Jeux vidéo" },
            { value: "game_artist_conceptuel", label: "Game Concept Artist", category: "Jeux vidéo" },
            { value: "game_animator_2d", label: "Animateur 2D jeu", category: "Jeux vidéo" },
            { value: "game_animator_3d", label: "Animateur 3D jeu", category: "Jeux vidéo" },
            { value: "game_sound_composer", label: "Compositeur / Sound Designer jeu", category: "Jeux vidéo" },
            { value: "game_technical_director", label: "Technical Director", category: "Jeux vidéo" },
            { value: "game_producer_assistant", label: "Assistant Producteur", category: "Jeux vidéo" },
            { value: "game_marketing_manager", label: "Marketing Manager jeu", category: "Jeux vidéo" },
            { value: "game_community_manager", label: "Community Manager jeu", category: "Jeux vidéo" },
            { value: "game_level_scripter", label: "Level Scripter", category: "Jeux vidéo" },
            { value: "game_programmer_physics", label: "Programmeur physique / physics", category: "Jeux vidéo" },
            { value: "game_programmer_ai_behavior", label: "Programmeur IA / comportement", category: "Jeux vidéo" },
            { value: "game_programmer_tools", label: "Programmeur outils / tools", category: "Jeux vidéo" },
            { value: "game_programmer_audio", label: "Programmeur audio", category: "Jeux vidéo" },
            { value: "game_3d_modeler", label: "Modeleur 3D personnage / environnement", category: "Jeux vidéo" },
            { value: "game_texture_artist", label: "Texture Artist", category: "Jeux vidéo" },
            { value: "game_rigger", label: "Rigger", category: "Jeux vidéo" },
            { value: "game_vfx_artist", label: "VFX Artist / Effets spéciaux", category: "Jeux vidéo" },
            { value: "game_animation_director", label: "Directeur animation", category: "Jeux vidéo" },
            { value: "game_storyboard_artist", label: "Storyboard Artist jeu", category: "Jeux vidéo" },
            { value: "game_ai_designer", label: "AI Designer / Concepteur IA", category: "Jeux vidéo" },
            { value: "game_network_engineer", label: "Network Engineer / Ingénieur réseau", category: "Jeux vidéo" },
            { value: "game_ui_programmer", label: "UI Programmer / Programmeur interface", category: "Jeux vidéo" },
            { value: "game_audio_engineer", label: "Audio Engineer / Ingénieur audio", category: "Jeux vidéo" },
            { value: "game_producer_executive", label: "Executive Producer", category: "Jeux vidéo" },
            { value: "game_quality_assurance_manager", label: "QA Manager", category: "Jeux vidéo" },
            { value: "game_localization_specialist", label: "Spécialiste localisation / traduction", category: "Jeux vidéo" },
            { value: "game_technical_artist_senior", label: "Senior Technical Artist", category: "Jeux vidéo" },
            { value: "game_environment_artist", label: "Environment Artist", category: "Jeux vidéo" },
            { value: "game_character_artist", label: "Character Artist", category: "Jeux vidéo" },

            // Arts numériques
            { value: "graphiste", label: "Graphiste", category: "Arts numériques" },
            { value: "designer_ui_ux", label: "Designer UI/UX", category: "Arts numériques" },
            { value: "motion_designer", label: "Motion Designer", category: "Arts numériques" },
            { value: "illustrateur_numérique", label: "Illustrateur numérique", category: "Arts numériques" },
            { value: "animateur_2d_numérique", label: "Animateur 2D numérique", category: "Arts numériques" },
            { value: "animateur_3d_numérique", label: "Animateur 3D numérique", category: "Arts numériques" },
            { value: "modeleur_3d_numérique", label: "Modeleur 3D numérique", category: "Arts numériques" },
            { value: "infographiste_3d", label: "Infographiste 3D", category: "Arts numériques" },
            { value: "webdesigner", label: "Webdesigner", category: "Arts numériques" },
            { value: "directeur_artistique_numérique", label: "Directeur artistique numérique", category: "Arts numériques" },
            { value: "illustrateur_conceptuel", label: "Illustrateur conceptuel / Concept Artist", category: "Arts numériques" },
            { value: "designer_jeu_mobile", label: "Designer jeu mobile", category: "Arts numériques" },
            { value: "designer_jeu_pc", label: "Designer jeu PC", category: "Arts numériques" },
            { value: "designer_jeu_console", label: "Designer jeu console", category: "Arts numériques" },
            { value: "artiste_vfx", label: "Artiste VFX / Effets spéciaux numériques", category: "Arts numériques" },
            { value: "compositeur_graphique", label: "Compositeur graphique / Compositing", category: "Arts numériques" },
            { value: "animateur_mocap", label: "Animateur Motion Capture", category: "Arts numériques" },
            { value: "designer_interactif", label: "Designer interactif / Interaction Designer", category: "Arts numériques" },
            { value: "developer_realite_virtuelle", label: "Développeur réalité virtuelle", category: "Arts numériques" },
            { value: "developer_realite_augmente", label: "Développeur réalité augmentée", category: "Arts numériques" },
            { value: "artiste_3d_env", label: "Artiste 3D environnement", category: "Arts numériques" },
            { value: "artiste_3d_personnage", label: "Artiste 3D personnage", category: "Arts numériques" },
            { value: "artiste_texture", label: "Texture Artist", category: "Arts numériques" },
            { value: "artiste_rigging", label: "Rigger / Artiste rigging", category: "Arts numériques" },
            { value: "animateur_3d_personnage", label: "Animateur 3D personnage", category: "Arts numériques" },
            { value: "animateur_3d_env", label: "Animateur 3D environnement", category: "Arts numériques" },
            { value: "graphiste_motion", label: "Graphiste motion / Motion Graphics", category: "Arts numériques" },
            { value: "designer_interface_interactive", label: "Designer interface interactive", category: "Arts numériques" },
            { value: "artiste_vfx_jeu", label: "Artiste VFX jeu vidéo", category: "Arts numériques" },
            { value: "artiste_compositing", label: "Artiste compositing", category: "Arts numériques" },
            { value: "designer_animation_interface", label: "Designer animation interface", category: "Arts numériques" },
            { value: "designer_jeu_interactif", label: "Designer jeu interactif", category: "Arts numériques" },
            { value: "artiste_effets_lumiere", label: "Artiste effets lumière / Lighting Artist", category: "Arts numériques" },
            { value: "artiste_effets_particules", label: "Artiste effets particules", category: "Arts numériques" },
            { value: "technicien_realite_virtuelle", label: "Technicien réalité virtuelle", category: "Arts numériques" },
            { value: "technicien_realite_augmente", label: "Technicien réalité augmentée", category: "Arts numériques" },
            { value: "artiste_illustration_conceptuelle", label: "Artiste illustration conceptuelle", category: "Arts numériques" },
            { value: "designer_character", label: "Character Designer numérique", category: "Arts numériques" },
            { value: "artiste_storyboard_numerique", label: "Artiste storyboard numérique", category: "Arts numériques" },
            { value: "chef_projet_numerique", label: "Chef de projet numérique", category: "Arts numériques" },
            { value: "directeur_creatif_numerique", label: "Directeur créatif numérique", category: "Arts numériques" },
            { value: "artiste_animation_2d", label: "Artiste animation 2D", category: "Arts numériques" },
            { value: "artiste_animation_3d", label: "Artiste animation 3D", category: "Arts numériques" },
            { value: "artiste_effets_visuels", label: "Artiste effets visuels / VFX", category: "Arts numériques" },
            { value: "artiste_compositing_3d", label: "Artiste compositing 3D", category: "Arts numériques" },
            { value: "graphiste_pub_numerique", label: "Graphiste publicité numérique", category: "Arts numériques" },
            { value: "illustrateur_jeu_video", label: "Illustrateur jeu vidéo", category: "Arts numériques" },
            { value: "designer_interaction_numerique", label: "Designer interaction numérique", category: "Arts numériques" },
            { value: "designer_multimedia", label: "Designer multimédia", category: "Arts numériques" },
            { value: "technicien_multimedia", label: "Technicien multimédia", category: "Arts numériques" }
        ];

        let selectedMetiers = [];
        const MAX_SELECTION = 3;

        const searchInput = document.getElementById('metierSearch');
        const dropdown = document.getElementById('dropdown');
        const selectedContainer = document.getElementById('selectedMetiers');
        const counterElement = document.getElementById('counter');

        function normalizeString(str) {
            return str.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
        }

        function updateCounter() {
            counterElement.textContent = `${selectedMetiers.length} / ${MAX_SELECTION} métiers sélectionnés`;
        }

        // nouvelle fonction : met à jour le champ input qui contient la liste
        function updateMetierInput() {
            // essaie d'abord de récupérer par id, sinon par name
            let input = document.getElementById('metierInput') || document.querySelector('input[name="metier"]');
            if (!input) return; // si pas de champ, on quitte silencieusement

            // on met dans la value les valeurs séparées par " || "
            input.value = selectedMetiers.map(m => m.label).join(' || ');
        }

        function renderSelectedMetiers() {
            selectedContainer.innerHTML = '';
            selectedMetiers.forEach(metier => {
                const tag = document.createElement('div');
                tag.className = 'selected-tag';
                tag.innerHTML = `
                    <span>${metier.label}</span>
                    <button onclick="removeMetier('${metier.value}')">×</button>
                `;
                selectedContainer.appendChild(tag);

            });
            updateCounter();
            updateMetierInput(); // <-- mise à jour de l'input à chaque rendu
        }

        function removeMetier(value) {
            selectedMetiers = selectedMetiers.filter(m => m.value !== value);
            renderSelectedMetiers();
            renderDropdown(searchInput.value);
        }

        window.removeMetier = removeMetier;

        function renderDropdown(searchTerm) {
            const normalizedSearch = normalizeString(searchTerm);

            if (!searchTerm) {
                dropdown.innerHTML = '';
                dropdown.classList.remove('active');
                return;
            }

            const filteredMetiers = metiers.filter(metier =>
                normalizeString(metier.label).includes(normalizedSearch) ||
                normalizeString(metier.value).includes(normalizedSearch)
            );

            if (filteredMetiers.length === 0) {
                dropdown.innerHTML = '<div class="no-results">Aucun métier trouvé</div>';
                dropdown.classList.add('active');
                return;
            }

            const groupedMetiers = {};
            filteredMetiers.forEach(metier => {
                if (!groupedMetiers[metier.category]) {
                    groupedMetiers[metier.category] = [];
                }
                groupedMetiers[metier.category].push(metier);
            });

            let html = '';
            Object.keys(groupedMetiers).forEach(category => {
                html += `<div class="dropdown-group">`;
                html += `<div class="dropdown-group-label">${category}</div>`;
                groupedMetiers[category].forEach(metier => {
                    const isSelected = selectedMetiers.some(m => m.value === metier.value);
                    const isDisabled = selectedMetiers.length >= MAX_SELECTION && !isSelected;
                    const classes = `dropdown-item ${isSelected ? 'selected' : ''} ${isDisabled ? 'disabled' : ''}`;
                    html += `<div class="${classes}" data-value="${metier.value}" data-label="${metier.label}">${metier.label}</div>`;
                });
                html += `</div>`;
            });

            dropdown.innerHTML = html;
            dropdown.classList.add('active');

            dropdown.querySelectorAll('.dropdown-item').forEach(item => {
                item.addEventListener('click', function() {
                    if (this.classList.contains('disabled')) return;

                    const value = this.getAttribute('data-value');
                    const label = this.getAttribute('data-label');
                    const metier = metiers.find(m => m.value === value);

                    if (selectedMetiers.some(m => m.value === value)) {
                        removeMetier(value);
                    } else if (selectedMetiers.length < MAX_SELECTION) {
                        selectedMetiers.push(metier);
                        renderSelectedMetiers();
                        renderDropdown(searchInput.value);

                    }
                });
            });
        }

        searchInput.addEventListener('input', function(e) {
            renderDropdown(e.target.value);
        });

        searchInput.addEventListener('focus', function(e) {
            if (e.target.value) {
                renderDropdown(e.target.value);
            }
        });

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.search-container')) {
                dropdown.classList.remove('active');
            }
        });

        updateCounter();
 </script>


<script>
    document.addEventListener("DOMContentLoaded", function () {

        const prenomInput = document.getElementById("prenom");
        const nomInput = document.getElementById("nom");
        const emailInput = document.getElementById("email");

        function genererEmail() {
            let prenom = prenomInput.value.trim().toLowerCase();
            let nom = nomInput.value.trim().toLowerCase();

            if (prenom !== "") {
                if (nom !== "") {
                    emailInput.value = prenom + nom + "@gmail.com";
                } else {
                    emailInput.value = prenom + "@gmail.com";
                }
            } else {
                emailInput.value = "";
            }
        }

        prenomInput.addEventListener("input", genererEmail);
        nomInput.addEventListener("input", genererEmail);

    });
</script>
<script>
document.getElementById("main1").addEventListener("submit", function(e) {

    let metierInput = document.getElementById("metierInput");

    if (!metierInput.value || metierInput.value.trim() === "") {
        e.preventDefault(); // bloque l'envoi

        alert("⚠️ Veuillez sélectionner au moins un métier !");
        
        document.getElementById("metierSearch").focus();
    }
});
if (!metierInput.value || metierInput.value.trim() === "") {
    e.preventDefault();

    document.getElementById("metierError").style.display = "block";
    document.getElementById("metierSearch").focus();
}
</script>
<div id="metierError" style="color:red; display:none;">
    Veuillez sélectionner au moins un métier
</div>

</section>
