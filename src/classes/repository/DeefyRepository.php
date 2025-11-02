<?php

namespace iutnc\deefy\repository;

use iutnc\deefy\audio\lists\Playlist;
use iutnc\deefy\audio\tracks\AudioTrack;
use iutnc\deefy\audio\tracks\PodcastTrack;
use PDO;
use PDOException;

class DeefyRepository
{
    private \PDO $pdo;
    private static ?DeefyRepository $instance = null;
    private static array $config = [];

    private function __construct(array $conf)
    {
        $this->pdo = new \PDO($conf['dsn'], $conf['user'], $conf['pass'],
            [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
    }

    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new DeefyRepository(self::$config);
        }
        return self::$instance;
    }

    public static function setConfig(string $file)
    {
        $conf = parse_ini_file($file);
        if ($conf === false) {
            throw new \Exception("Error reading configuration file");
        }
        $driver = $conf['driver'];
        $host = $conf['host'];
        $database = $conf['database'];
        self::$config = [
            'dsn' => "$driver:host=$host;dbname=$database;charset=utf8mb4",
            'user' => $conf['username'],
            'pass' => $conf['password']
        ];
    }


    public function findPlaylistById(int $id): ?Playlist {
        $query = "SELECT * FROM playlist WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) {
            return null;
        }
        $playlist = new Playlist($data['nom']);
        $playlist->setID((int)$data['id']);
        $this->loadTrack($id, $playlist);
        return $playlist;
    }

    public function findPlaylistsByUserEmail(string $email): array
    {
        $query = "SELECT p.id FROM playlist p INNER JOIN user2playlist u2p ON p.id = u2p.id_pl
                                              INNER JOIN User u ON u.id = u2p.id_user WHERE u.email = :email";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['email' => $email]);
        $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $playlists = [];
        if (!empty($ids)) {
            foreach ($ids as $id) {
                $playlist = $this->findPlaylistById((int)$id);
                if ($playlist !== null) {
                    $playlists[] = $playlist;
                }
            }
        }
        return $playlists;
    }

    public function loadTrack(int $idpl, Playlist $pl): void
    {
        $query = "SELECT id_track FROM playlist2track WHERE id_pl = :id_pl";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['id_pl' => $idpl]);
        $tracks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($tracks)) {
            return;
        }
        foreach ($tracks as $t) {
            $query2 = "SELECT * FROM track WHERE id = :id";
            $stmt2 = $this->pdo->prepare($query2);
            $stmt2->execute(['id' => $t['id_track']]);
            $trackData = $stmt2->fetch(PDO::FETCH_ASSOC);

            if ($trackData) {
                $tr = new PodcastTrack(
                    $trackData['titre'],
                    $trackData['filename']
                );
                $tr->setID((int)$trackData['id']);
                $pl->ajouterPiste($tr);
            }
        }
    }

    public function deleteTrack(string $name): string
    {
        $playlist = unserialize($_SESSION['playlist']);
        $idPlaylist = $playlist->getID();
        $query = "SELECT t.id 
              FROM track t
              INNER JOIN playlist2track p2t ON t.id = p2t.id_track
              WHERE p2t.id_pl = :id_pl AND t.titre = :titre";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([
            'id_pl' => $idPlaylist,
            'titre' => $name
        ]);
        $trackId = $stmt->fetchColumn();
        if (!$trackId) {
            return "Aucune piste nommée '$name' trouvée dans la playlist.";
        }
        $query2 = "DELETE FROM playlist2track WHERE id_pl = :id_pl AND id_track = :id_track";
        $stmt2 = $this->pdo->prepare($query2);
        $stmt2->execute([
            'id_pl' => $idPlaylist,
            'id_track' => $trackId
        ]);
        $query3 = "DELETE FROM track WHERE id = :id";
        $stmt3 = $this->pdo->prepare($query3);
        $stmt3->execute(['id' => $trackId]);
        $query4 = "SELECT id_track FROM playlist2track WHERE id_pl = :id_pl ORDER BY no_piste_dans_liste ASC";
        $stmt4 = $this->pdo->prepare($query4);
        $stmt4->execute(['id_pl' => $idPlaylist]);
        $tracks = $stmt4->fetchAll(PDO::FETCH_COLUMN);
        $no = 1;
        foreach ($tracks as $tid) {
            $query5 = "UPDATE playlist2track SET no_piste_dans_liste = :no WHERE id_pl = :id_pl AND id_track = :id_track";
            $stmt5 = $this->pdo->prepare($query5);
            $stmt5->execute([
                'no' => $no,
                'id_pl' => $idPlaylist,
                'id_track' => $tid
            ]);
            $no++;
        }
        $audiolist = $playlist->findAudioTrack($name);
        if(isset($audiolist)){
            $playlist->supprimerPiste($audiolist);
            $_SESSION['playlist'] = serialize($playlist);
            return $name . " a était supprimer.";
        }
        return $name . " ne peut pas être supprimer.";
    }

    public function saveEmptyPlaylist(Playlist $pk): Playlist {
        $query = "INSERT INTO playlist (nom) VALUES (:nom)";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['nom' => $pk->nom]);
        $pk->setID($this->pdo->lastInsertId());
        if (isset($_SESSION['user'])) {
            $query2 = "SELECT ID FROM User WHERE email = :email";
            $stmt2 = $this->pdo->prepare($query2);
            $stmt2->execute(['email' => $_SESSION['user']]);
            $data = $stmt2->fetch(PDO::FETCH_ASSOC);
            if ($data) {
                $query3 = "INSERT INTO user2playlist (id_user, id_pl) VALUES (:id_user, :id_pl)";
                $stmt3 = $this->pdo->prepare($query3);
                $stmt3->execute([
                    'id_user' => $data['ID'],
                    'id_pl'   => $pk->getID(),
                ]);
            } else {
                throw new Exception("Utilisateur non trouvé pour l'email " . $_SESSION['user']);
            }
        }
        return $pk;
    }

    public function savePiste(AudioTrack $track): AudioTrack {
        $query = "INSERT INTO track (titre, filename) VALUES (:titre, :filename)";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([
            'titre' => $track->titre,
            'filename' => $track->chemin,
            ]);
        $track->setID((int)$this->pdo->lastInsertId());
        if (isset($_SESSION['playlist'])) {
            $playlist = unserialize($_SESSION['playlist']);
            $query2 = "SELECT COUNT(*) FROM playlist2track WHERE id_pl = :id_pl";
            $stmt2 = $this->pdo->prepare($query2);
            $stmt2->execute(['id_pl' => $playlist->getID()]);
            $nb = (int)$stmt2->fetchColumn() + 1;
            $query3 = "INSERT INTO playlist2track (id_pl, id_track, no_piste_dans_liste)
                   VALUES (:id_pl, :id_track, :no)";
            $stmt3 = $this->pdo->prepare($query3);
            $stmt3->execute([
                'id_pl' => $playlist->getID(),
                'id_track' => $track->getID(),
                'no' => $nb
            ]);
        }

        return $track;
    }



    public function getHashUser(string $mail) : string{
        $query = "SELECT passwd FROM User WHERE email = :email";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['email' => $mail]);
        $hash = $stmt->fetchColumn();
        return $hash;
    }

    public function checkPasswordStrength(string $pass): bool {
        echo $pass;
        $length = (strlen($pass) >= 10);
        $digit = preg_match("#[\d]#", $pass); // au moins un digit
        $special = preg_match("#[\W]#", $pass); // au moins un car. spécial
        $lower = preg_match("#[a-z]#", $pass); // au moins une minuscule
        $upper = preg_match("#[A-Z]#", $pass); // au moins une majuscule
        if (!$length || !$digit || !$special || !$lower || !$upper)return false;
        return true;
    }

    public function getPdo()
    {
        return $this->pdo;
    }

    public function checkUserConnect(string $mail): bool
    {
        $query = "SELECT * FROM User WHERE email = :mail";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['mail' => $mail]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return false;
        }
            return true;
    }
    public function addUserBD($email, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
        $query = "INSERT INTO User (email, passwd, role) VALUES (:email, :passwd, 1)";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([
            'email' => $email,
            'passwd' => $hash,
        ]);
    }

    public function deletePlaylist(Playlist $pl): string
    {
        $id = $pl->getID();
        $query1 = "DELETE FROM playlist2track WHERE id_pl = :id_pl";
        $stmt1 = $this->pdo->prepare($query1);
        $stmt1->execute(['id_pl' => $id]);
        $query2 = "DELETE FROM user2playlist WHERE id_pl = :id_pl";
        $stmt2 = $this->pdo->prepare($query2);
        $stmt2->execute(['id_pl' => $id]);
        $query3 = "DELETE FROM playlist WHERE id = :id";
        $stmt3 = $this->pdo->prepare($query3);
        $stmt3->execute(['id' => $id]);
        $pls = unserialize($_SESSION['playlist']);
        if($pls->getID() === $pl->getID()) {
            $_SESSION['playlist'] = null;
        }
        return "Playlist supprimée à l'ID : " . $id . ".";
    }


}