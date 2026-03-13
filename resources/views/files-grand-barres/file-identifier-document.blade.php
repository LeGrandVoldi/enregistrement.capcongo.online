<div class="col-lg-12" style="margin-bottom : 20px" id="b1" >
    <div class="header" onclick="toggleBlock()"  style="border: 1px solid #ccc;border-radius:5px" id="clickFiles">Un document pour m'identifier</div>
    <div class="file-list" id="file-list" >
    <div style="border: 1px solid #ccc;">
            <div class="file-item"><span style="color: red">*</span>Je renseigne 1 document au minimum</div>
            <div class="file-item">
                <span class="file-name">Carte d'électeur</span>
                <span class="actions">
                    <div id="les3_1">
                        @include('troisBoules')
                    </div>
                </span>
            </div>
            <div class="file-item">
                <span class="file-name">Passport</span>
                <span class="actions">
                    <div id="les3_2">
                        @include('troisBoules')
                    </div>
                </span>
            </div>
            <div class="file-item">
                <span class="file-name">Certificat de nationalité</span>
                <span class="actions">
                    <div id="les3_3">
                        @include('troisBoules')
                    </div>
                </span>
            </div>
            <div class="file-item">
                <span class="file-name">Acte de naissance</span>
                <span class="actions">
                    <div id="les3_4">
                        @include('troisBoules')
                    </div>
                </span>
            </div>
            <div class="file-item">
                <span class="file-name">Attestation de naissance</span>
                <span class="actions">
                    <div id="les3_5">
                        @include('troisBoules')
                    </div>
                </span>
            </div>
            <div class="file-item">
                <span class="file-name">Permis de conduire</span>
                <span class="actions">
                    <div id="les3_6">
                        @include('troisBoules')
                    </div>
                </span>
            </div>
            <div class="file-item">
                <span class="file-name">Casier judiciaire</span>
                <span class="actions">
                    <div id="les3_7">
                        @include('troisBoules')
                    </div>
                </span>
            </div>
            <div class="file-item">
                <span class="file-name">Jugement supplétif</span>
                <span class="actions">
                    <div id="les3_7">
                        @include('troisBoules')
                    </div>
                </span>
            </div>
    </div>

    <!-- Ajoute plus de fichiers ici -->
    </div>
</div>
<div class="col-lg-12" style="margin-bottom : 20px;height:100vh;" id="b2" >
    @include('blocks/voirPDF')
</div>
