<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';
function responderEstadoPrenda(int $codigoHttp, array $datos): void { http_response_code($codigoHttp); echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { responderEstadoPrenda(405, ['correcto'=>false,'mensaje'=>'Metodo no permitido.']); }
exigirSesionAdministrativa(true); $d=json_decode(file_get_contents('php://input')?:'',true); if(!is_array($d)){responderEstadoPrenda(400,['correcto'=>false,'mensaje'=>'JSON invalido.']);}
$id=filter_var($d['id_prenda']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); $estado=trim((string)($d['estado']??'')); $activo=array_key_exists('activo',$d)?(int)(bool)$d['activo']:null;
if($id===false||($estado!==''&&!in_array($estado,['disponible','reservada','rentada','limpieza','reparacion','no_disponible'],true))){responderEstadoPrenda(400,['correcto'=>false,'mensaje'=>'Los datos de estado no son validos.']);}
try{$pdo=obtenerConexionPDO(); if($activo!==null){$q=$pdo->prepare('UPDATE prendas SET activo=:activo,updated_at=CURRENT_TIMESTAMP WHERE id_prenda=:id');$q->execute(['activo'=>$activo,'id'=>$id]);}else{$q=$pdo->prepare('UPDATE prendas SET estado=:estado,updated_at=CURRENT_TIMESTAMP WHERE id_prenda=:id');$q->execute(['estado'=>$estado,'id'=>$id]);} responderEstadoPrenda(200,['correcto'=>true,'mensaje'=>'Estado actualizado.']);}catch(Throwable $e){responderEstadoPrenda(500,['correcto'=>false,'mensaje'=>'No fue posible actualizar el estado.']);}
