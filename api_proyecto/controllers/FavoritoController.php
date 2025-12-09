<?php
require_once __DIR__ . '/../models/Favorito.php';
require_once __DIR__ . '/../core/jwt_helper.php'; // para token

class FavoritoController
{
    private $model;

    public function __construct()
    {
        $this->model = new Favorito();
    }

    public function obtener() {
        $idUsuario = $this->getUserIdFromToken();
        if (!$idUsuario) return $this->jsonError("Usuario no válido");
        $data = $this->model->obtener($idUsuario);
        return $this->jsonSuccess($data);
    }
    public function agregar() {
    // CAMBIO TEMPORAL: ID FIJO
    $idUsuario = 2; // <--- Usa un ID que sepas que existe en tu DB
    // $idUsuario = $this->getUserIdFromToken();
    // if (!$idUsuario) return $this->jsonError("Usuario no válido");
    $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['id_producto'])) return $this->jsonError("Datos incompletos");

        $ok = $this->model->agregar($idUsuario, $input['id_producto']);
        return $ok ? $this->jsonSuccess("Agregado a favoritos") : $this->jsonError("No se pudo agregar");
    }

    public function eliminar($idProducto) {
        $idUsuario = $this->getUserIdFromToken();
        if (!$idUsuario) return $this->jsonError("Usuario no válido");

        $ok = $this->model->eliminar($idUsuario, $idProducto);
        return $ok ? $this->jsonSuccess("Eliminado de favoritos") : $this->jsonError("No se pudo eliminar");
    }

    public function vaciar() {
        $idUsuario = $this->getUserIdFromToken();
        if (!$idUsuario) return $this->jsonError("Usuario no válido");

        $ok = $this->model->vaciar($idUsuario);
        return $ok ? $this->jsonSuccess("Favoritos vaciados") : $this->jsonError("No se pudo vaciar");
    }

    private function jsonSuccess($data) {
        header('Content-Type: application/json');
        echo json_encode(['status'=>'success','data'=>$data]);
        exit;
    }

    private function jsonError($msg) {
        header('Content-Type: application/json');
        echo json_encode(['status'=>'error','message'=>$msg]);
        exit;
    }

    private function getUserIdFromToken(): int {
        $token = getBearerToken();
        if (!$token) return 0;
        $secretKey = "TU_SECRETO"; // reemplazar
        try {
            $decoded = \Firebase\JWT\JWT::decode($token, $secretKey, ['HS256']);
            return (int)$decoded->id_usuario;
        } catch (Exception $e) {
            return 0;
        }
    }
}
