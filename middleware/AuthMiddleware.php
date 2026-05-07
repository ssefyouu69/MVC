<?php


class AuthMiddleware{
    private $next;

    public function __construct($next){
        $this->next = $next;
    }

    /**
     * Permet de vérifier si l'utilisateur est authentifié
     * @param array $request
     * @return mixed
     */
    public function handle(?array $request) {

        $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // autoriser login
        if ($url === BASE_URL . '/login') {
            return $this->next->handle($request);
        }
    


        if (!$this->isAuthenticated()) {
            $this->redirectToLogin();
        }
        if (!method_exists($this->next, 'handle')) {
            throw new Exception('Next middleware invalide');
        }

        return $this->next->handle($request);
    }

    private function isAuthenticated(): bool {
        return isset($_SESSION['user']);
    }

    private function redirectToLogin(): void {
        header('Location: '.BASE_URL.'/login');
        exit;
    }
}