<div id="bloc_art" class="HoriVerCenter transition">
    <div id="mon_bloc_art">
        <svg id="fermerModifART" onclick="fermerArt()"  xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24"><path class="fermer" fill="#34495E" d="M19.1 4.9C15.2 1 8.8 1 4.9 4.9S1 15.2 4.9 19.1s10.2 3.9 14.1 0s4-10.3.1-14.2m-4.3 11.3L12 13.4l-2.8 2.8l-1.4-1.4l2.8-2.8l-2.8-2.8l1.4-1.4l2.8 2.8l2.8-2.8l1.4 1.4l-2.8 2.8l2.8 2.8z"/></svg>
        <div id="contenaire_art">
            <div class="card">
                <div class="card-header">
                  <h3 class="card-title" style="color : #9f6e26"><b>Artistes ({{ $nbrArt }})</b></h3>
                  
                 
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <b><p style="color : #9cb7bd ">Hommes -> 78 %</p></b>
                    <b><p style="color : #9cb7bd ">Femmes -> 22 %</p></b>
                    <b><p style="color : #9cb7bd ">Moyenne Age -> 38 ans 8 mois</p></b>
                    <table id="example1" class="table table-bordered table-hover">         
                        <thead>
                        <tr>
                            <th>nom</th>
                            <th>postnom</th>
                            <th>prénom</th>
                            <th>pseudo</th>
                            <th>sexe</th>
                            <th>âge</th>
                        </tr>
                        </thead>
                        <tbody id="tbody">
                        @for ($i = 0; $i < count($datas); $i++)
                          <tr>
                            <td>{{ $datas[$i]['nom']}}</td>
                            <td>{{ $datas[$i]['postnom']}}</td>
                            <td>{{ $datas[$i]['prenom']}}</td>
                            <td>{{ $datas[$i]['pseudo']}}</td>
                            <td>{{ $sexes[$i]['genre']}}</td>
                            <td>confidentiel</td>
                          </tr>
                        @endfor
                        @for ($i = 0; $i < count($datas); $i++)
                          <tr>
                            <td>{{ $datas[$i]['nom']}}</td>
                            <td>{{ $datas[$i]['postnom']}}</td>
                            <td>{{ $datas[$i]['prenom']}}</td>
                            <td>{{ $datas[$i]['pseudo']}}</td>
                            <td>{{ $sexes[$i]['genre']}}</td>
                            <td>confidentiel</td>
                          </tr>
                        @endfor
                        
                        </tbody>
                        <tfoot>
                        
                        </tfoot>
                    </table>
                </div>
            </div> 
        </div>
    </div>     
 </div>