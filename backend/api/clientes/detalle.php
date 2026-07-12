<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';
function responderDetalleCliente(int $codigoHttp, array $datos): void { http_response_code($codigoHttp); echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { responderDetalleCliente(405, ['correcto'=>false,'mensaje'=>'Metodo no permitido.']); }
exigirSesionAdministrativa(true);
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); if($id===false||$id===null){responderDetalleCliente(400,['correcto'=>false,'mensaje'=>'El cliente indicado no es valido.']);}
try{$pdo=obtenerConexionPDO();$q=$pdo->prepare('SELECT id_cliente,nombres,apellidos,telefono,correo,identificacion_referencia,direccion,notas,activo,created_at FROM clientes WHERE id_cliente=:id LIMIT 1');$q->execute(['id'=>$id]);$cliente=$q->fetch();if(!$cliente){responderDetalleCliente(404,['correcto'=>false,'mensaje'=>'El cliente no existe.']);}$r=$pdo->prepare('SELECT id_renta,folio,estado,total_renta,entrega_prevista,devolucion_prevista,created_at FROM rentas WHERE id_cliente=:id ORDER BY created_at DESC');$r->execute(['id'=>$id]);responderDetalleCliente(200,['correcto'=>true,'cliente'=>$cliente,'rentas'=>$r->fetchAll()]);}catch(Throwable $e){responderDetalleCliente(500,['correcto'=>false,'mensaje'=>'No fue posible consultar el cliente.']);}
