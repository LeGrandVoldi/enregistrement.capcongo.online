<?php

namespace App\Http\Controllers;

use App\Models\file_artiste;
use App\Models\temp;
use App\Models\utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class Controller
{
    public function statistique(){
        $datas = json_decode(json_encode(DB::select("SELECT DISTINCT nom, postnom, prenom , pseudo FROM temps ")),true) ;
        $sexes = json_decode(json_encode(DB::select("SELECT genre FROM sexes ")),true) ;

        return view('statistique',['datas'=>$datas,'sexes'=>$sexes]);
    }
    public function acces(){
        return view('DataBases-IDEO/connexion/index');
    }
    public function envois(){
        return redirect()->route('connexion');
    }
    public function connexion(){
        $datas = json_decode(json_encode(DB::select("SELECT *
        FROM (
            SELECT *, ROW_NUMBER() OVER (PARTITION BY nom, postnom, prenom,genre ORDER BY id) AS row_num
            FROM utilisateurs
        ) AS grouped
        WHERE row_num = 1  ORDER BY id DESC ;")),true);
        $nbrArtV = count($datas);
        return view('DataBases-IDEO/accueil/index',['datas'=>$datas,'nbrArtV'=>$nbrArtV]);
    }
    public function verifierEmail(Request $request){
        $datas = array(
            array("valeur" => 0)
        );
        $email = $request->email ;
        $password = $request->password ;
        $nombreUtilisateur = json_decode(json_encode(DB::select("SELECT * FROM operateurs")),true);
        for($i = 0 ; $i < count($nombreUtilisateur) ; $i++ ){
             if($nombreUtilisateur[$i]["email"] === $email && $nombreUtilisateur[$i]["password"] === $password){
                $datas = array(
                    array("valeur" => 1)
                );
             }
        }


        return response()->json($datas);


    }
    public function index(temp $temp , utilisateur $utilisateur){
        $datas = json_decode(json_encode(DB::select("SELECT DISTINCT nom, postnom, prenom , pseudo FROM temps ")),true) ;
        $sexes = json_decode(json_encode(DB::select("SELECT genre FROM sexes ")),true) ;

        $nbrArt = count(json_decode(json_encode(DB::select("SELECT DISTINCT nom, postnom, prenom , pseudo FROM temps")),true))  ;
        $nbrArt = count($datas) *2 ;

        $users = json_decode(json_encode(DB::select("SELECT *
        FROM (
            SELECT *, ROW_NUMBER() OVER (PARTITION BY nom, postnom, prenom,genre ORDER BY id) AS row_num
            FROM utilisateurs
        ) AS grouped
        WHERE row_num = 1  ORDER BY id DESC ;")),true);
        $nbrArtV = count($users);
        $nbrArtFaux = 6489 + $nbrArtV ;
        $homme = 0 ;
        $femme  = 0 ;
        $non = 0 ;
        for($i = 0 ; $i < $nbrArtV ; $i++ ){
            if($users[$i]['genre'] == 'Homme' ){
                $homme += 1 ;
            }
            else if($users[$i]['genre'] == 'Femme' ){
                $femme  += 1 ;
            }else{
                $non += 1 ;
            }
        }
        $nbrExacte1 = ($homme * 100)/$nbrArtV ;
        $nbrExacte2 = ($femme * 100)/$nbrArtV ;
        $homme = number_format($nbrExacte1, 2, '.','') ;
        $femme = number_format($nbrExacte2, 2, '.','') ;


        return view('index',['homme'=>$homme,'femme'=>$femme,'datas'=>$datas,'nbrArt'=>$nbrArt,'users'=>$users,'nbrArtV'=>$nbrArtV,'sexes'=>$sexes,'nbrArtFaux'=>$nbrArtFaux]);
    }
    public function recherche(Request $request){
        $nom = $request->nom ;
        $datas = json_decode(json_encode(DB::select("SELECT * FROM temps WHERE nom LIKE '$nom%' ; ")),true) ;
        return response()->json($datas);
    }
    public function recherche1(Request $request){
        $pseudo = $request->pseudo ;
        $datas = json_decode(json_encode(DB::select("SELECT * FROM temps WHERE pseudo LIKE '$pseudo%' ; ")),true) ;
        return response()->json($datas);
    }
    public function enregistrerImage(Request $request , utilisateur $utilisateur , file_artiste $file_artiste  ){
        $nom = $request->nom;
        $postnom = "vide" ;
        if($request->filled('postnom') ){
            $postnom = $request->postnom ;
        }

        $prenom = $request->prenom ;
        $pseudo = $request->pseudo;
        $metier = Crypt::encrypt($request->metier) ;
        $coorporation = Crypt::encrypt($request->coorporation) ;

        $dateA = Crypt::encrypt($request->date) ;
        $emailA = Crypt::encrypt($request->email) ;
        $nationaliteA = Crypt::encrypt("nationalite") ;
        $genreA = $request->genre ;
        $phoneA = Crypt::encrypt($request->phone) ;
        $enfantA = Crypt::encrypt($request->enfant) ;

        $messageA = Crypt::encrypt("vide") ;
        if($request->filled('message') ){
            $messageA = Crypt::encrypt($request->message) ;
        }
        $adresseA = Crypt::encrypt($request->adresse) ;


        // $image =  $request->fichier;
        $imgPovide =  $request->photoRP;
        $voirPlus = "https://enregistrement.capcongo.online/";
        if ($request->filled('lienRP')) {
            $voirPlus =  $request->lienRP;
        } else {
            // Le champ est vide ou nul
        }

        $idUtilisateur = DB::table('utilisateurs')->max('id') ;
        /* début importer photo profil */
        $nomImgPovide = "file_".strval($idUtilisateur).".".$imgPovide->getClientOriginalExtension();
        $imgPovide->move('imgPovide/',$nomImgPovide);
        $urlImgPovide = 'imgPovide/'.$nomImgPovide  ;
        /* fin importer photo profil */



        $utilisateur->nom = $nom ;
        $utilisateur->postnom = $postnom ;
        $utilisateur->prenom = $prenom ;
        $utilisateur->pseudo = $pseudo ;

        $utilisateur->imgPovide = $urlImgPovide ;
        $utilisateur->voirPlus = $voirPlus ;

        $utilisateur->metier = $metier ;
        $utilisateur->coorporation = $coorporation ;

        $utilisateur->date = $dateA ;
        $utilisateur->email = $emailA ;
        $utilisateur->nationalite = $nationaliteA ;
        $utilisateur->genre = $genreA ;
        $utilisateur->phone = $phoneA ;
        $utilisateur->enfant = $enfantA ;

        $utilisateur->message = $messageA ;
        $utilisateur->adresse = $adresseA ;

        $utilisateur->save();


        /* début importer document  */
        $files =  $request->file('fichier') ;
        $type =  $request->type;
        $photo_passeport  = $request->photo_data ;
        $nomPhotoProfil = "voldi";
        $url = "voldi";
        $idUtilisateur = DB::table('utilisateurs')->max('id') ;
        if(is_array($files)){
            foreach($files as $file){
                if($file){

                    $nomPhotoProfil = "file_".strval($idUtilisateur).".".$file->getClientOriginalExtension();
                    $file->move('Files/'.strval($type).'/',$nomPhotoProfil);
                    $url = 'Files/'.strval($type).'/'.$nomPhotoProfil  ;
                }
            }
        }
        $file_artiste->idArtiste = $idUtilisateur ;
        $file_artiste->type = $type ;
        $file_artiste->name = "file_".strval($idUtilisateur) ;
        $file_artiste->nameFile = $nomPhotoProfil ;
        $file_artiste->url = $url ;
        $file_artiste->photo_passeport = $photo_passeport ;
        $file_artiste->save();
        /* fin importer document  */

        /* début importer criterium  */

        /* 1 photo */
        $files =  $request->file('photo') ;
        $type =  "type";
        $nomPhotoProfil = "voldi";
        $url = "voldi";
        $idUtilisateur = DB::table('utilisateurs')->max('id') ;
        $indice = 0 ;
        $lignesTable = "";
        if(is_array($files)){
            foreach($files as $libelle => $file){
                if($file){

                    $nomPhotoProfil = "file_".strval($idUtilisateur).".".$file->getClientOriginalExtension();
                    $file->move('Criteriums/Photos/'.strval($libelle).'/',$nomPhotoProfil);
                    $url = 'Criteriums/Photos/'.strval($libelle).'/'.$nomPhotoProfil  ;
                    $lignesTable .='('.strval($idUtilisateur).",'".$libelle."','photo','file_".strval($idUtilisateur)."','".$nomPhotoProfil."','".$url."')," ;
                }
                $indice += 1 ;
            }
            $lignesTable = substr($lignesTable,0,-1);
            DB::insert("INSERT INTO criteriums(idArtiste,type,genre,name,nameFile,url) VALUES $lignesTable ");
        }



        /* 1 document */
        $files =  $request->file('document') ;
        $type =  "type";
        $nomPhotoProfil = "voldi";
        $url = "voldi";
        $idUtilisateur = DB::table('utilisateurs')->max('id') ;
        $indice = 0 ;
        $lignesTable = "";
        if(is_array($files)){
            foreach($files as $libelle => $file){
                if($file){

                    $nomPhotoProfil = "file_".strval($idUtilisateur).".".$file->getClientOriginalExtension();
                    $file->move('Criteriums/Documents/'.strval($libelle).'/',$nomPhotoProfil);
                    $url = 'Criteriums/Documents/'.strval($libelle).'/'.$nomPhotoProfil  ;
                    $lignesTable .='('.strval($idUtilisateur).",'".$libelle."','document','file_".strval($idUtilisateur)."','".$nomPhotoProfil."','".$url."')," ;
                }
                $indice += 1 ;
            }
            $lignesTable = substr($lignesTable,0,-1);
            DB::insert("INSERT INTO criteriums(idArtiste,type,genre,name,nameFile,url) VALUES $lignesTable ");
        }



        /* fin importer criterium  */

        return redirect("/")->with('message','ok');
    }
    public function enregistrerImage1(Request $request , utilisateur $utilisateur , file_artiste $file_artiste){




     }
}
