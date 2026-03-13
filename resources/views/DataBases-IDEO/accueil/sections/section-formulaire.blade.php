<?php
     use Illuminate\Support\Facades\Crypt;
?>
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
                                            <div class="title">Impression Artistes</div>
                                               <p>  total -> {{$nbrArtV}}  </p>
                                            <div id="main1_1">
                                                <div id="m__1">
                                                    <img id="art" src="{{ asset('img/art.jpeg') }}" alt="" width="150px" height="150px" style="height : 150px">
                                                </div>

                                            </div>
                                            
                                    </div>
                                    <div class="card">
                                    
                                    
                                        <div class="card-body">
                                            <table id="example1" class="table table-bordered table-hover">
                                                <thead>
                                                <tr>
                                                    <th>nom</th>
                                                    <th>postnom</th>
                                                    <th>prénom</th>
                                                    <th>pseudo</th>
                                                    <th>genre</th>
                                                    <th>metier</th>
                                                    <th>profession</th>
                                                    <th>coorporation</th>
                                                    <th>date de naissance</th>
                                                    <th>nombre d'enfants</th>
                                                    <th>email</th>
                                                    <th>phone</th>
                                                    <th>adresse physique</th>
                                                    <th>message</th>
                                                    <th>document d'identité</th>
                                                    <th>criteriums</th>
                                                </tr>
                                                </thead>
                                                <tbody id="tbody">
                                                <?php  for($i = 0; $i < count($datas); $i++): ?>
                                                    <tr>
                                                        <td><?= $datas[$i]['nom'] ?></td>
                                                        <td><?= $datas[$i]['postnom'] ?></td>
                                                        <td><?= $datas[$i]['prenom'] ?></td>
                                                        <td><?= $datas[$i]['pseudo'] ?></td>
                                                        <td><?= $datas[$i]['genre'] ?></td>
                                                        <td><?= Crypt::decrypt($datas[$i]['metier'])?></td>
                                                        <td><?= Crypt::decrypt($datas[$i]['coorporation'])?></td>
                                                        <td><?= $datas[$i]['profession'] ?></td>
                                                        <td><?= Crypt::decrypt($datas[$i]['date'])?></td>
                                                        <td><?= Crypt::decrypt($datas[$i]['enfant'])?></td>
                                                        <td><a href="mailto:<?= Crypt::decrypt($datas[$i]['email'])?>"><?= Crypt::decrypt($datas[$i]['email'])?></a></td>
                                                        <td><a href="tel:<?= Crypt::decrypt($datas[$i]['phone'])?>"><?= Crypt::decrypt($datas[$i]['phone'])?></a></td>
                                                        <td><?= Crypt::decrypt($datas[$i]['adresse'])?></td>
                                                        <td><?= Crypt::decrypt($datas[$i]['message'])?></td>
                                                        <?php $id = $datas[$i]['id'] ; $row = json_decode(json_encode(DB::select("SELECT * FROM file_artistes where idArtiste = $id ;")),true); ?>
                                                        <?php  if(count($row) == 0): ?>
                                                            <td>Carte_electeur</td>
                                                        <?php  else : ?> 
                                                            <td><a href="<?= $row[0]['url'] ?>" download="<?= $row[0]['nameFile'] ?>"><p><?= $row[0]['type'] ?></p> </a></td>
                                                        <?php  endif ?>         
                                                        <?php $id = $datas[$i]['id'] ; $row = json_decode(json_encode(DB::select("SELECT * FROM criteriums where idArtiste = $id ;")),true); ?>
                                                            <?php  if(count($row) == 0): ?>
                                                               <td>Aucun</td>
                                                            <?php  else : ?> 
                                                               <td>
                                                                   <?php  $chaine = ""; ?>  
                                                                   <table border="0" width="100%">
                                                                    <?php  for($y = 0; $y < count($row); $y++): ?>
                                                                        <?php  if($y + 1 == count($row) ): ?>
                                                                          <?php  $chaine .= $row[$y]['type']."/".$row[$y]['genre'] ; ?>
                                                                        <?php  else : ?> 
                                                                          <?php  $chaine .= $row[$y]['type']."/".$row[$y]['genre']." et "; ?>
                                                                        <?php  endif ?>
                                                                    <?php  endfor ?>
                                                                    <tr>
                                                                        <td><?= count($row) ?> = <i><span><?=  $chaine ; ?> </span></i></td>
                                                                    </tr>
                                                                   <?php  for($y = 0; $y < count($row); $y++): ?>
                                                                        <tr>
                                                                            <td><a href="<?= $row[$y]['url'] ?>" download="<?= $row[$y]['nameFile'] ?>"><p><?= $row[$y]['type']."/".$row[$y]['genre'] ?></p> </a></td>
                                                                        </tr>
                                              
                                                                   <?php  endfor ?>
                                                                   </table>
                                                               </td>      
                                                            <?php  endif ?>        
                                                    </tr>
                                                <?php  endfor ?>
                                    
                                                </tbody>
                                                <tfoot>
                                    
                                                </tfoot>
                                            </table>
                                        </div>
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
</section>
