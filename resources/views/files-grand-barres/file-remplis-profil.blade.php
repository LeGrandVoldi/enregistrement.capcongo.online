<div class="col-lg-12" style="margin-bottom : 20px"  >
    <div class="header" onclick="toggleBlockRP()"  style="border: 1px solid #ccc;border-radius:5px" id="clickMonProfil">Je remplis mon profil</div>
    <div class="file-list" id="file-listRP" >
    <div id="attachment" style="border: 1px solid #ccc;height:200px;max-height:250px">
        <div class="b_3">
            <span class="b_3_1"></span>
            <span class="file-name b_3_2"> Mon profil</span>
            <span class="actions b_3_3">
                    <div class="col-lg-12"  style="margin-bottom : 20px">
                            <div class="header" onclick="toggleBlockAttachments('file-listRP_1')"  style="border: 1px solid #ccc;border-radius:5px;padding:5px;background-color:#fbfcfc">Attachment</div>
                            <div class="file-list" id="file-listRP_1" >
                            <div style="border: 1px solid #ccc;" class="height_">
                                    <div class="file-item part_">
                                            <input type="file" name="photoRP" id="photoRP" accept="image/*" hidden>
                                            <span class="file-name part_1">Photo</span>
                                            <span class="actions part_2">
                                                <div id="les3_3">
                                                    <div class="col-lg-12"  style="margin-bottom : 20px">
                                                        <div class="header" onclick="toggleBlockAttachments('file-listRP_1_')"  style="border: 1px solid #ccc;border-radius:5px;padding:5px;background-color:#fbfcfc">options</div>
                                                        <div class="file-list" id="file-listRP_1_" >
                                                            <div style="border: 1px solid #ccc;">
                                                                    <div class="file-item transition" id="bacgRP1" >
                                                                            <span class="file-name" onclick="importIMGs('photoRP','img','bacgRP1')" >import</span>
                                                                            <span class="actions">
                                                                                <div id="les3_3">

                                                                                </div>
                                                                            </span>
                                                                    </div>
                                                                    <div class="file-item transition" >
                                                                            <span class="file-name" onclick="deletes('photoRP','bacgRP1')" >delete</span>
                                                                            <span class="actions">
                                                                                <div id="les3_4">

                                                                                </div>
                                                                            </span>
                                                                    </div>
                                                            </div>
                                                            <!-- Ajoute plus de fichiers ici -->
                                                        </div>

                                                    </div>

                                                </div>
                                            </span>
                                    </div>
                                    <div class="file-item part_">
                                        <span class="file-name part_1">lien réseaux sociaux </span>
                                        <span class="actions part_2">

                                            <input type="text" class="wpcf7-form-control wpcf7-select" id="lienRP" name="lienRP" autocomplete="off" >

                                        </span>
                                    </div>
                            </div>
                            <!-- Ajoute plus de fichiers ici -->
                            </div>

                    </div>
            </span>
        </div>
    </div>
    <!-- Ajoute plus de fichiers ici -->
    </div>
</div>