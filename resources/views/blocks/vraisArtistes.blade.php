<div id="bloc_artV" class="HoriVerCenter transition">
    <div id="mon_bloc_artV">
        <svg id="fermerModifARTV" onclick="fermerArtV()"  xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24"><path class="fermer" fill="#34495E" d="M19.1 4.9C15.2 1 8.8 1 4.9 4.9S1 15.2 4.9 19.1s10.2 3.9 14.1 0s4-10.3.1-14.2m-4.3 11.3L12 13.4l-2.8 2.8l-1.4-1.4l2.8-2.8l-2.8-2.8l1.4-1.4l2.8 2.8l2.8-2.8l1.4 1.4l-2.8 2.8l2.8 2.8z"/></svg>
        <div id="contenaire_artV">
            <div class="card">
                <div class="card-header">
                  <h3 class="card-title" style="color : #9f6e26"><b>Artistes ({{ $nbrArtV }})</b></h3>
                  
                 
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <table id="example2" class="table table-bordered table-hover">         
                        <thead>
                        <tr>
                            <th>nom</th>
                            <th>postnom</th>
                            <th>prénom</th>
                            <th>pseudo</th>
                        </tr>
                        </thead>
                        <tbody id="tbody">
                        @forelse ($users as $user)
                        <tr>
                            <td>{{ $user['nom']}}</td>
                            <td>{{ $user['postnom']}}</td>
                            <td>{{ $user['prenom']}}</td>
                            <td>{{ $user['pseudo']}}</td>
                        </tr>
                        @empty
                        
                        @endforelse
                        
                        </tbody>
                        <tfoot>
                        
                        </tfoot>
                    </table>
                </div>
            </div> 
        </div>
    </div>     
 </div>