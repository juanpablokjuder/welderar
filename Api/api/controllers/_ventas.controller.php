<?php
class Ventas
{
    public function obtener()
    {
        try {
            $database = new Database();
            $param = [];
            $ventas = $database->executeQuery(
                "SELECT 
                V.id AS 'Id',
                V.IdCliente AS 'IdCliente',
                V.Estado AS 'Estado',
                V.FechaAlta AS 'FechaAlta',
                VC.Nombre AS 'NombreCliente',
                VC.Email AS 'EmailCliente',
                VMP.descripcion AS 'MedioPago'
                FROM tbl_ventas V
                LEFT JOIN tbl_ventas_clientes VC ON V.IdCliente = VC.Id
                LEFT JOIN tbl_ventas_medio_pago VMP ON V.idMedioPago = VMP.id",
                $param
            );
            $aux = 0;
            foreach ($ventas as $venta) {
                $param2 = [
                    'idVenta' => $venta['Id']
                ];
                $ventas[$aux]['Detalle'] = $database->executeQuery(
                    "SELECT 
                    VD.Cantidad AS 'Cantidad',
                    C.Nombre AS 'Color',
                    P.Nombre AS 'Producto'
                    FROM `tbl_ventas_detalles` VD 
                    LEFT JOIN tbl_productos P ON VD.`IdProducto` = P.`id`
                    LEFT JOIN tbl_colores C ON VD.`IdColor` = C.`id`
                    WHERE VD.`IdVenta` = :idVenta ",
                    $param2
                );

                $aux++;
            }
            return $ventas;
        } catch (\Throwable $th) {
            return $th;
        }
    }
}