<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';
function responderClientes(int $codigoHttp, array $datos): void { http_response_code($codigoHttp); echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { responderClientes(405, ['correcto'=>false,'mensaje'=>'Metodo no permitido.']); }
exigirSesionAdministrativa(true);
$buscar=trim((string)($_GET['buscar']??''));
try{$pdo=obtenerConexionPDO();$sql='SELECT id_cliente,nombres,apellidos,telefono,correo,activo,created_at FROM clientes';$params=[];if($buscar!==''){$sql.=' WHERE nombres LIKE :b OR apellidos LIKE :b OR telefono LIKE :b OR correo LIKE :b';$params['b']='%'.$buscar.'%';}$sql.=' ORDER BY apellidos,nombres';$q=$pdo->prepare($sql);$q->execute($params);$clientes=$q->fetchAll();responderClientes(200,['correcto'=>true,'total'=>count($clientes),'clientes'=>$clientes]);}catch(Throwable $e){responderClientes(500,['correcto'=>false,'mensaje'=>'No fue posible consultar clientes.']);}
