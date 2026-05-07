<?php

namespace App\Http\Controllers;

use App\Models\file_artiste;
use App\Models\temp;
use App\Models\utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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
        $datas = array(array("valeur" => 0));
        $email = $request->email;
        $password = $request->password;
        $nombreUtilisateur = json_decode(json_encode(DB::select("SELECT * FROM operateurs")),true);
        for($i = 0; $i < count($nombreUtilisateur); $i++){
            if($nombreUtilisateur[$i]["email"] === $email && $nombreUtilisateur[$i]["password"] === $password){
                $datas = array(array("valeur" => 1));
            }
        }
        return response()->json($datas);
    }

    public function index(temp $temp, utilisateur $utilisateur){
        $datas = json_decode(json_encode(DB::select("SELECT DISTINCT nom, postnom, prenom , pseudo FROM temps ")),true);
        $sexes = json_decode(json_encode(DB::select("SELECT genre FROM sexes ")),true);
        $nbrArt = count($datas) * 2;

        // Stats légères : uniquement genre + count, sans charger tous les champs
        $statsGenre = json_decode(json_encode(DB::select("
            SELECT genre, COUNT(*) as total
            FROM (
                SELECT genre, ROW_NUMBER() OVER (PARTITION BY nom, postnom, prenom, genre ORDER BY id) AS row_num
                FROM utilisateurs
            ) AS grouped
            WHERE row_num = 1
            GROUP BY genre
        ")), true);

        $nbrArtV = 0;
        $homme   = 0;
        $femme   = 0;
        foreach ($statsGenre as $row) {
            $nbrArtV += $row['total'];
            if ($row['genre'] === 'Homme') $homme = $row['total'];
            elseif ($row['genre'] === 'Femme') $femme = $row['total'];
        }

        $nbrArtFaux = 6489 + $nbrArtV;
        $homme = $nbrArtV > 0 ? number_format(($homme * 100) / $nbrArtV, 2, '.', '') : '0.00';
        $femme = $nbrArtV > 0 ? number_format(($femme * 100) / $nbrArtV, 2, '.', '') : '0.00';

        // Seulement les 10 premiers pour le rendu initial
        $users = json_decode(json_encode(DB::select("
            SELECT *
                FROM (
                    SELECT *,
                    ROW_NUMBER() OVER (
                        PARTITION BY nom, postnom, prenom, genre
                        ORDER BY id DESC
                    ) AS row_num
                    FROM utilisateurs
                ) AS grouped
                WHERE row_num = 1
                ORDER BY id DESC
                LIMIT 10
        ")), true);

        return view('index', [
            'homme'      => $homme,
            'femme'      => $femme,
            'datas'      => $datas,
            'nbrArt'     => $nbrArt,
            'users'      => $users,
            'nbrArtV'    => $nbrArtV,
            'sexes'      => $sexes,
            'nbrArtFaux' => $nbrArtFaux,
        ]);
    }

    /**
     * Endpoint AJAX — chargement progressif des utilisateurs (scroll infini)
     */
    public function loadMoreUsers(Request $request){
        $offset = max(0, (int) $request->get('offset', 0));
        $limit  = 10;

        $users = json_decode(json_encode(DB::select("
            SELECT *
            FROM (
                SELECT *, ROW_NUMBER() OVER (PARTITION BY nom, postnom, prenom, genre ORDER BY id) AS row_num
                FROM utilisateurs
            ) AS grouped
            WHERE row_num = 1
            ORDER BY id DESC
            LIMIT {$limit} OFFSET {$offset}
        ")), true);

        $capUrl = 'https://enregistrement.capcongo.online/';

        foreach ($users as &$user) {
            // Déchiffrement sécurisé du métier
            try {
                $user['metierDecrypted'] = Crypt::decrypt($user['metier']);
            } catch (\Exception $e) {
                $user['metierDecrypted'] = '';
            }

            // URL complète de la photo
            $user['imgUrl'] = asset($user['imgPovide'] ?? '');

            // Détection réseau social
            $voirPlus = $user['voirPlus'] ?? '';
            $isSocial = \Illuminate\Support\Str::contains($voirPlus, [
                'facebook.com','instagram.com','tiktok.com',
                'x.com','twitter.com','linkedin.com',
                'youtube.com','youtu.be',
            ]);

            $network = '';
            if ($isSocial) {
                if (\Illuminate\Support\Str::contains($voirPlus, 'facebook.com'))       $network = 'facebook';
                elseif (\Illuminate\Support\Str::contains($voirPlus, 'instagram.com'))  $network = 'instagram';
                elseif (\Illuminate\Support\Str::contains($voirPlus, 'tiktok.com'))     $network = 'tiktok';
                elseif (\Illuminate\Support\Str::contains($voirPlus, ['x.com','twitter.com'])) $network = 'x';
                elseif (\Illuminate\Support\Str::contains($voirPlus, 'linkedin.com'))   $network = 'linkedin';
                elseif (\Illuminate\Support\Str::contains($voirPlus, ['youtube.com','youtu.be'])) $network = 'youtube';
                else $network = 'social';
            }

            $user['isSocial'] = $isSocial;
            $user['network']  = $network;
            $user['showCta']  = $isSocial;
            $user['isCapUrl'] = ($voirPlus === $capUrl);

            // Supprimer les champs chiffrés sensibles de la réponse JSON
            unset($user['metier'], $user['date'], $user['email'], $user['nationalite'],
                  $user['phone'], $user['enfant'], $user['message'], $user['adresse'],
                  $user['coorporation'], $user['row_num']);
        }
        unset($user);

        return response()->json([
            'users'      => $users,
            'hasMore'    => count($users) === $limit,
            'nextOffset' => $offset + count($users),
        ]);
    }

    public function recherche(Request $request){
        $nom = $request->nom;
        $datas = json_decode(json_encode(DB::select("SELECT * FROM temps WHERE nom LIKE '$nom%' ; ")),true);
        return response()->json($datas);
    }

    public function recherche1(Request $request){
        $pseudo = $request->pseudo;
        $datas = json_decode(json_encode(DB::select("SELECT * FROM temps WHERE pseudo LIKE '$pseudo%' ; ")),true);
        return response()->json($datas);
    }

    public function enregistrerImage(Request $request, utilisateur $utilisateur, file_artiste $file_artiste){
        $nom     = $request->nom;
        $postnom = $request->filled('postnom') ? $request->postnom : "vide";
        $prenom  = $request->prenom;
        $pseudo  = $request->pseudo;

        $metier      = Crypt::encrypt($request->metier);
        $coorporation = Crypt::encrypt($request->coorporation);
        $dateA       = Crypt::encrypt($request->date);
        $emailA      = Crypt::encrypt($request->email);
        $nationaliteA = Crypt::encrypt("nationalite");
        $genreA      = $request->genre;
        $phoneA      = Crypt::encrypt($request->phone);
        $enfantA     = Crypt::encrypt($request->enfant);
        $messageA    = $request->filled('message') ? Crypt::encrypt($request->message) : Crypt::encrypt("vide");
        $adresseA    = Crypt::encrypt($request->adresse);

        $imgPovide = $request->photoRP;
        $voirPlus  = $request->filled('lienRP') ? $request->lienRP : "https://enregistrement.capcongo.online/";

        $idUtilisateur = DB::table('utilisateurs')->max('id');
        $nomImgPovide  = "file_".strval($idUtilisateur).".".$imgPovide->getClientOriginalExtension();
        $imgPovide->move('imgPovide/', $nomImgPovide);
        $urlImgPovide  = 'imgPovide/'.$nomImgPovide;

       

        /*
        |--------------------------------------------------------------------------
        | Récupération du dernier identifiant
        |--------------------------------------------------------------------------
        */
        $dernierUtilisateur = DB::table('utilisateurs')
            ->whereNotNull('identifiants')
            ->orderByDesc('id')
            ->first();
       
        $dateIdentifiant =  Carbon::parse($request->date)->format('Y.m.d');

        $numero = 250;

        if ($dernierUtilisateur && !empty($dernierUtilisateur->identifiants)) {

            /*
            |--------------------------------------------------------------------------
            | Exemple :
            | 2020.01.02.CD.00001000
            |--------------------------------------------------------------------------
            */

            preg_match('/(\d+)$/', $dernierUtilisateur->identifiants, $matches);

            if (isset($matches[1])) {
                $numero = intval($matches[1]) + 1;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Génération finale
        |--------------------------------------------------------------------------
        */
        $identifiant = $dateIdentifiant . '.CD.' . str_pad($numero, 8, '0', STR_PAD_LEFT);

        $utilisateur->identifiants = $identifiant;
        $utilisateur->nom          = $nom;
        $utilisateur->postnom      = $postnom;
        $utilisateur->prenom       = $prenom;
        $utilisateur->pseudo       = $pseudo;
        $utilisateur->imgPovide    = $urlImgPovide;
        $utilisateur->voirPlus     = $voirPlus;
        $utilisateur->metier       = $metier;
        $utilisateur->coorporation = $coorporation;
        $utilisateur->date         = $dateA;
        $utilisateur->email        = $emailA;
        $utilisateur->nationalite  = $nationaliteA;
        $utilisateur->genre        = $genreA;
        $utilisateur->phone        = $phoneA;
        $utilisateur->enfant       = $enfantA;
        $utilisateur->message      = $messageA;
        $utilisateur->adresse      = $adresseA;
        $utilisateur->save();

        $files = $request->file('fichier');
        $type  = $request->type;
        $photo_passeport = $request->photo_data;
        $nomPhotoProfil  = "voldi";
        $url = "voldi";
        $idUtilisateur = DB::table('utilisateurs')->max('id');
        if (is_array($files)) {
            foreach ($files as $file) {
                if ($file) {
                    $nomPhotoProfil = "file_".strval($idUtilisateur).".".$file->getClientOriginalExtension();
                    $file->move('Files/'.strval($type).'/', $nomPhotoProfil);
                    $url = 'Files/'.strval($type).'/'.$nomPhotoProfil;
                }
            }
        }
        $file_artiste->idArtiste      = $idUtilisateur;
        $file_artiste->type           = $type;
        $file_artiste->name           = "file_".strval($idUtilisateur);
        $file_artiste->nameFile       = $nomPhotoProfil;
        $file_artiste->url            = $url;
        $file_artiste->photo_passeport = $photo_passeport;
        $file_artiste->save();

        // Photos critérium
        $files = $request->file('photo');
        $idUtilisateur = DB::table('utilisateurs')->max('id');
        $lignesTable = "";
        if (is_array($files)) {
            foreach ($files as $libelle => $file) {
                if ($file) {
                    $nomPhotoProfil = "file_".strval($idUtilisateur).".".$file->getClientOriginalExtension();
                    $file->move('Criteriums/Photos/'.strval($libelle).'/', $nomPhotoProfil);
                    $url = 'Criteriums/Photos/'.strval($libelle).'/'.$nomPhotoProfil;
                    $lignesTable .= '('.strval($idUtilisateur).",'".$libelle."','photo','file_".strval($idUtilisateur)."','".$nomPhotoProfil."','".$url."'),";
                }
            }
            if ($lignesTable) {
                $lignesTable = rtrim($lignesTable, ',');
                DB::insert("INSERT INTO criteriums(idArtiste,type,genre,name,nameFile,url) VALUES $lignesTable");
            }
        }

        // Documents critérium
        $files = $request->file('document');
        $idUtilisateur = DB::table('utilisateurs')->max('id');
        $lignesTable = "";
        if (is_array($files)) {
            foreach ($files as $libelle => $file) {
                if ($file) {
                    $nomPhotoProfil = "file_".strval($idUtilisateur).".".$file->getClientOriginalExtension();
                    $file->move('Criteriums/Documents/'.strval($libelle).'/', $nomPhotoProfil);
                    $url = 'Criteriums/Documents/'.strval($libelle).'/'.$nomPhotoProfil;
                    $lignesTable .= '('.strval($idUtilisateur).",'".$libelle."','document','file_".strval($idUtilisateur)."','".$nomPhotoProfil."','".$url."'),";
                }
            }
            if ($lignesTable) {
                $lignesTable = rtrim($lignesTable, ',');
                DB::insert("INSERT INTO criteriums(idArtiste,type,genre,name,nameFile,url) VALUES $lignesTable");
            }
        }

        return redirect("/")->with('message','ok');
    }

    public function enregistrerImage1(Request $request, utilisateur $utilisateur, file_artiste $file_artiste){
        // à compléter
    }
    public function searchUsers(Request $request)
    {
        $term = trim($request->get('q', ''));

        if ($term === '') {
            return response()->json(['users' => []]);
        }

        $like = "%{$term}%";

        $users = json_decode(json_encode(DB::select("
            SELECT *
            FROM (
                SELECT *,
                    ROW_NUMBER() OVER (PARTITION BY nom, postnom, prenom, genre ORDER BY id DESC) AS row_num
                FROM utilisateurs
                WHERE nom LIKE ?
                OR postnom LIKE ?
                OR prenom LIKE ?
                OR pseudo LIKE ?
                OR genre LIKE ?
                OR voirPlus LIKE ?
            ) AS grouped
            WHERE row_num = 1
            ORDER BY id DESC
            LIMIT 50
        ", [$like, $like, $like, $like, $like, $like])), true);

        $capUrl = 'https://enregistrement.capcongo.online/';

        foreach ($users as &$user) {
            try {
                $user['metierDecrypted'] = Crypt::decrypt($user['metier']);
            } catch (\Exception $e) {
                $user['metierDecrypted'] = '';
            }

            $user['imgUrl'] = asset($user['imgPovide'] ?? '');

            $voirPlus = $user['voirPlus'] ?? '';
            $isSocial = \Illuminate\Support\Str::contains($voirPlus, [
                'facebook.com','instagram.com','tiktok.com',
                'x.com','twitter.com','linkedin.com',
                'youtube.com','youtu.be',
            ]);

            $network = '';
            if ($isSocial) {
                if (\Illuminate\Support\Str::contains($voirPlus, 'facebook.com')) $network = 'facebook';
                elseif (\Illuminate\Support\Str::contains($voirPlus, 'instagram.com')) $network = 'instagram';
                elseif (\Illuminate\Support\Str::contains($voirPlus, 'tiktok.com')) $network = 'tiktok';
                elseif (\Illuminate\Support\Str::contains($voirPlus, ['x.com','twitter.com'])) $network = 'x';
                elseif (\Illuminate\Support\Str::contains($voirPlus, 'linkedin.com')) $network = 'linkedin';
                elseif (\Illuminate\Support\Str::contains($voirPlus, ['youtube.com','youtu.be'])) $network = 'youtube';
                else $network = 'social';
            }

            $user['isSocial'] = $isSocial;
            $user['network']  = $network;
            $user['showCta']  = $isSocial;
            $user['isCapUrl'] = ($voirPlus === $capUrl);

            unset($user['metier'], $user['date'], $user['email'], $user['nationalite'],
                $user['phone'], $user['enfant'], $user['message'], $user['adresse'],
                $user['coorporation']);
        }
        unset($user);

        return response()->json([
            'users' => $users
        ]);
    }
}