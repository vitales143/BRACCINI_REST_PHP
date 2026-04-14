<?php


//imposta risposta formato json
header("Content-Type: application/json");

//connessione al database
$connessione =new mysqli("localhost", "root", "", "libri_db");

//controlla errore connessione
if ($connessione->connect_error){

    //manda errore server
    http_response_code(500);

    //stampa errore
    echo json_encode(["errore" => "connessione fallita"]);

    //ferma esecuzione
    exit;
}


//legge metodo http usato
$metodo=$_SERVER['REQUEST_METHOD'];


//sceglie operazione in base al metodo
switch($metodo) {

    //caso richiesta get
    case "GET":

        //query per prendere tutti i libri
        $query= "SELECT * FROM libri";

        //esegue query
        $risultato = $connessione->query($query);

        //crea array vuoto libri
        $libri =[];

        //scorre risultati query
        while($riga = $risultato->fetch_assoc()){

            //aggiunge riga dentro array
            $libri[]= $riga;
        }


        //manda lista libri in json
        echo json_encode($libri);

        //fine caso get
        break;





    //caso richiesta post
    case "POST":

        //legge json ricevuto
        $dati= json_decode(file_get_contents("php://input"), true);

        //controlla se dati mancanti
        if(!isset($dati["id"], $dati["titolo"], $dati["autore"], $dati["anno"])){

            //errore richiesta sbagliata
            http_response_code(400);

            //messaggio errore
            echo json_encode(["errore"=>"dati mancanti"]);

            //ferma esecuzione
            exit;
        }


        //salva id
        $id= $dati["id"];

        //salva titolo
        $titolo= $dati["titolo"];

        //salva autore
        $autore= $dati["autore"];

        //salva anno
        $anno = $dati["anno"];

        //query inserimento libro
        $query ="INSERT INTO libri VALUES ($id, '$titolo', '$autore', $anno)";


        //esegue query inserimento
        if($connessione->query($query)) {

            //creazione riuscita
            http_response_code(201);

            //restituisce libro creato
            echo json_encode($dati);

        } 
        else {

            //errore server
            http_response_code(500);

            //messaggio errore
            echo json_encode(["errore"=>"inserimento fallito"]);
        }


        //fine caso post
        break;





    //caso richiesta delete
    case "DELETE":

        //controlla se id manca
        if(!isset($_GET["id"])){

            //errore richiesta
            http_response_code(400);

            //messaggio errore
            echo json_encode(["errore"=>"id mancante"]);

            //ferma esecuzione
            exit;
        }


        //prende id da url
        $id= $_GET["id"];

        //query delete libro
        $query= "DELETE FROM libri WHERE id=$id";

        //esegue query delete
        if($connessione->query($query) && $connessione->affected_rows > 0) {

            //messaggio successo
            echo json_encode(["messaggio"=>"libro eliminato"]);

        } 
        else {

            //errore libro non trovato
            http_response_code(404);

            //messaggio errore
            echo json_encode(["errore"=>"libro non trovato"]);
        }

        //fine caso delete
        break;


    //caso richiesta put
    case "PUT":

        //controlla se id manca
        if(!isset($_GET["id"])) {

            //errore richiesta
            http_response_code(400);

            //messaggio errore
            echo json_encode(["errore"=>"id mancante"]);

            //ferma esecuzione
            exit;
        }

        //salva id
        $id= $_GET["id"];

        //legge json ricevuto
        $dati= json_decode(file_get_contents("php://input"), true);

        //salva titolo
        $titolo=$dati["titolo"];

        //salva autore
        $autore=$dati["autore"];

        //salva anno
        $anno= $dati["anno"];

        //query update libro
        $query= "UPDATE libri 
                SET titolo='$titolo',
                    autore='$autore',
                    anno=$anno
                WHERE id=$id";


        //esegue query update
        if($connessione->query($query) && $connessione->affected_rows > 0) {

            //messaggio successo
            echo json_encode(["messaggio"=>"libro aggiornato"]);

        } 
        else {
            //errore libro non trovato
            http_response_code(404);

            //messaggio errore
            echo json_encode(["errore"=>"libro non trovato"]);
        }


        //fine caso put
        break;

    //caso metodo non valido
    default:

        //errore metodo non consentito
        http_response_code(405);

        //messaggio errore
        echo json_encode(["errore"=>"metodo non consentito"]);
}


//chiude connessione database
$connessione->close();

?>