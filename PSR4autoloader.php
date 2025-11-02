<?php
class PSR4Autoloader {
    private string $prefixe;
    private string $racine;

    public function __construct(string $prefixe, string $racine){
        $this->prefixe = trim($prefixe, '\\') . '\\';
        $this->racine = rtrim($racine, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    }

    public function loadClass(string $classe){
        $len = strlen($this->prefixe);
        if (strncmp($this->prefixe, $classe, $len) !== 0) {
            return;
        }
        $relativeClass = substr($classe, $len);
        $fichier = $this->racine
            . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass)
            . '.php';
        if (file_exists($fichier)) {
            require $fichier;
        }
    }

    public function register(){
        spl_autoload_register([$this, 'loadClass']);
    }
}
