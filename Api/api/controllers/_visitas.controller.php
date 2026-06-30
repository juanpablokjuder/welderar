<?php

class Visita
{

    public function insertar()
    {
        try {

            $database = new Database();

            $rawBody = file_get_contents("php://input");

            // Decodifica el JSON recibido
            $data = json_decode($rawBody, true);
            // DATOS DESDE EL BACK
            $ip = $data['ip'] ?? '';
            $userAgent = $data['user_agent'] ?? '';
            $referer = $data['referer'] ?? null;
            $url = $data['url'] ?? null;

            // 1️⃣ Verificar si ya hubo visita en los últimos 15 minutos
            $paramsCheck = [
                'ip' => $ip
            ];

            $sqlCheck = "SELECT 1
            FROM tbl_visitas
            WHERE ip = :ip
              AND fecha >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)
            LIMIT 1";

            $existe = $database->executeQuery($sqlCheck, $paramsCheck);

            // 2️⃣ Si NO existe, insertar
            // `executeQuery` puede devolver un array, un int (rowCount) o un id.
            // Normalizamos a un número de filas para evitar pasar un entero a count().
            if (is_countable($existe)) {
                $existsCount = count($existe);
            } elseif (is_int($existe) || is_numeric($existe)) {
                $existsCount = intval($existe);
            } else {
                $existsCount = 0;
            }

            if ($existsCount === 0) {

                $paramsInsert = [
                    'ip' => $ip,
                    'user_agent' => $userAgent,
                    'url' => $url,
                    'referer' => $referer
                ];

                $sqlInsert = "INSERT INTO tbl_visitas (fecha, ip, user_agent, url, referer)
                VALUES (NOW(), :ip, :user_agent, :url, :referer)";

                $database->executeQuery($sqlInsert, $paramsInsert);
            }

            return "OK";

        } catch (\Throwable $th) {
            $database = new Database();

            $database->executeQuery("INSERT INTO tbl_log (file,line, message, fecha) VALUES ('visitas.controller.php',0,:message, NOW())", ['message' => $th->getMessage()]);

        }
    }

    public function countTodos()
    {
        try {

            $database = new Database();

            $sql = "SELECT COUNT(*) AS 'Visitas' FROM tbl_visitas";

            return $database->executeQuery($sql, []);

        } catch (\Throwable $th) {
            $database = new Database();

            $database->executeQuery("INSERT INTO tbl_log (file,line, message, fecha) VALUES ('visitas.controller.php',0,:message, NOW())", ['message' => $th->getMessage()]);

        }
    }
}