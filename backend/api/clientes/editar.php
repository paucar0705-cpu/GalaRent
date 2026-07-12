<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';
function responderEditarCliente(int $codigoHttp, array $datos): void { http_response_code($codigoHttp); echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { responderEditarCliente(405, ['correcto'=>false,'mensaje'=>'Metodo no permitido.']); }
exigirSesionAdministrativa(true);
$d=json_decode(file_get_contents('php://input')?:'',true); if(!is_array($d)){responderEditarCliente(400,['correcto'=>false,'mensaje'=>'JSON invalido.']);}
$id=filter_var($d['id_cliente']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);$n=trim((string)($d['nombres']??''));$a=trim((string)($d['apellidos']??''));$t=trim((string)($d['telefono']??''));$c=trim((string)($d['correo']??''));$dir=trim((string)($d['direccion']??''));$notas=trim((string)($d['notas']??''));$activo=array_key_exists('activo',$d)?(int)(bool)$d['activo']:1;
if($id===false||$n===''||$a===''||$t===''||($c!==''&&!filter_var($c,FILTER_VALIDATE_EMAIL))){responderEditarCliente(400,['correcto'=>false,'mensaje'=>'Los datos del cliente no son validos.']);}
try{$pdo=obtenerConexionPDO();$q=$pdo->prepare('UPDATE clientes SET nombres=:nombres,apellidos=:apellidos,telefono=:telefono,correo=:correo,direccion=:direccion,notas=:notas,activo=:activo,updated_at=CURRENT_TIMESTAMP WHERE id_cliente=:id');$q->execute(['nombres'=>$n,'apellidos'=>$a,'telefono'=>$t,'correo'=>$c!==''?$c:null,'direccion'=>$dir!==''?$dir:null,'notas'=>$notas!==''?$notas:null,'activo'=>$activo,'id'=>$id]);responderEditarCliente(200,['correcto'=>true,'mensaje'=>'Cliente actualizado.']);}catch(Throwable $e){responderEditarCliente(500,['correcto'=>false,'mensaje'=>'No fue posible actualizar el cliente.']);}
