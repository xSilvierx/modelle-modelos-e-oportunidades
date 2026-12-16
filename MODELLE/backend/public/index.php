<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
if ($_SERVER['REQUEST_METHOD']==='OPTIONS') { http_response_code(204); exit; }
function out(mixed $data,int $status=200): never { http_response_code($status); echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); exit; }
function body(): array { $d=json_decode(file_get_contents('php://input'),true); return is_array($d)?$d:$_POST; }
function db(): PDO { static $p=null; if(!$p){$p=new PDO('mysql:host='.getenv('DB_HOST').';dbname='.getenv('DB_NAME').';charset=utf8mb4',getenv('DB_USER'),getenv('DB_PASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);} return $p; }
function user(): ?array { return $_SESSION['user']??null; }
function need(?string $role=null): array { $u=user(); if(!$u) out(['error'=>'Faça login para continuar.'],401); if($role && $u['tipo']!==$role && $u['tipo']!=='admin') out(['error'=>'Você não tem permissão para esta ação.'],403); return $u; }
function route(): string { return parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH) ?: '/'; }
function method(): string { return $_SERVER['REQUEST_METHOD']; }
try {
 $p=route(); $m=method(); $d=body();
 if($p==='/health') out(['status'=>'ok','app'=>'MODÉLLE']);
 if($p==='/api/register' && $m==='POST') {
  $nome=trim($d['nome']??''); $email=strtolower(trim($d['email']??'')); $senha=(string)($d['senha']??''); $tipo=$d['tipo']??'modelo';
  if(strlen($nome)<3 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($senha)<8 || !in_array($tipo,['modelo','marca'],true)) out(['error'=>'Confira nome, e-mail, tipo de conta e senha (mínimo 8 caracteres).'],422);
  if($tipo==='modelo' && (int)($d['idade']??0)<16) out(['error'=>'A idade mínima para cadastro é 16 anos.'],422);
  if($tipo==='modelo' && (trim($d['cidade']??'')==='' || (float)($d['altura']??0)<1.0 || (float)($d['altura']??0)>2.3)) out(['error'=>'Informe cidade e altura válida.'],422);
  if($tipo==='marca' && trim($d['empresa']??'')==='') out(['error'=>'Informe o nome da empresa.'],422);
  $pdo=db(); $pdo->beginTransaction();
  try { $s=$pdo->prepare('INSERT INTO usuarios(nome,email,senha,tipo) VALUES(?,?,?,?)'); $s->execute([$nome,$email,password_hash($senha,PASSWORD_DEFAULT),$tipo]); $uid=(int)$pdo->lastInsertId();
   if($tipo==='modelo') { $s=$pdo->prepare('INSERT INTO modelos(usuario_id,cidade,idade,altura,bio,experiencia,categoria) VALUES(?,?,?,?,?,?,?)'); $s->execute([$uid,trim($d['cidade']??''),(int)($d['idade']??0),(float)($d['altura']??0),trim($d['bio']??''),trim($d['experiencia']??'Iniciante'),trim($d['categoria']??'Moda')]); }
   else { $s=$pdo->prepare('INSERT INTO marcas(usuario_id,empresa,site,descricao) VALUES(?,?,?,?)'); $s->execute([$uid,trim($d['empresa']??$nome),trim($d['site']??''),trim($d['descricao']??'')]); }
   $pdo->commit(); $_SESSION['user']=['id'=>$uid,'nome'=>$nome,'email'=>$email,'tipo'=>$tipo]; out(['message'=>'Cadastro realizado e salvo no banco de dados!','user'=>user()],201);
  } catch(Throwable $e){$pdo->rollBack(); if($e instanceof PDOException && $e->getCode()==='23000') out(['error'=>'Este e-mail já está cadastrado.'],409); throw $e; }
 }
 if($p==='/api/login' && $m==='POST') { $s=db()->prepare('SELECT id,nome,email,senha,tipo FROM usuarios WHERE email=?');$s->execute([strtolower(trim($d['email']??''))]);$r=$s->fetch();if(!$r||!password_verify((string)($d['senha']??''),$r['senha']))out(['error'=>'E-mail ou senha incorretos.'],401);unset($r['senha']);$_SESSION['user']=$r;out(['user'=>$r,'message'=>'Login realizado.']); }
 if($p==='/api/logout' && $m==='POST'){session_destroy();out(['message'=>'Você saiu da conta.']);}
 if($p==='/api/me' && $m==='GET') out(['user'=>user()]);
 if($p==='/api/models' && $m==='GET') { $sql="SELECT m.id,u.nome,u.email,m.cidade,m.idade,m.altura,m.bio,m.experiencia,m.categoria,m.foto,m.criado_em FROM modelos m JOIN usuarios u ON u.id=m.usuario_id WHERE m.aprovado=1"; $args=[]; foreach(['cidade'=>'m.cidade','categoria'=>'m.categoria','experiencia'=>'m.experiencia'] as $k=>$col){if(!empty($_GET[$k])){$sql.=" AND $col LIKE ?";$args[]='%'.$_GET[$k].'%';}} if(!empty($_GET['nome'])){$sql.=' AND u.nome LIKE ?';$args[]='%'.$_GET['nome'].'%';} if(!empty($_GET['altura_min'])){$sql.=' AND m.altura>=?';$args[]=(float)$_GET['altura_min'];} if(!empty($_GET['altura_max'])){$sql.=' AND m.altura<=?';$args[]=(float)$_GET['altura_max'];} $sql.=' ORDER BY m.criado_em DESC';$s=db()->prepare($sql);$s->execute($args);out(['data'=>$s->fetchAll(),'total'=>$s->rowCount()]); }
 if($p==='/api/models/mine' && $m==='GET') { $u=need('modelo');$s=db()->prepare('SELECT m.*,u.nome,u.email FROM modelos m JOIN usuarios u ON u.id=m.usuario_id WHERE u.id=?');$s->execute([$u['id']]);out(['data'=>$s->fetch()]); }
 if(preg_match('#^/api/models/(\d+)$#',$p,$mt) && $m==='DELETE'){ $u=need('admin');$s=db()->prepare('DELETE FROM usuarios WHERE id=(SELECT usuario_id FROM modelos WHERE id=?)');$s->execute([(int)$mt[1]]);out(['message'=>'Perfil removido.']); }
 if($p==='/api/opportunities' && $m==='GET'){ $sql="SELECT o.*,b.empresa FROM oportunidades o JOIN marcas b ON b.id=o.marca_id WHERE o.status='aberta' ORDER BY o.criado_em DESC";$s=db()->query($sql);out(['data'=>$s->fetchAll()]); }
 if($p==='/api/opportunities' && $m==='POST'){ $u=need('marca');$s=db()->prepare('SELECT id FROM marcas WHERE usuario_id=?');$s->execute([$u['id']]);$b=$s->fetch();if(!$b)out(['error'=>'Perfil de marca não encontrado.'],404);$titulo=trim($d['titulo']??'');$desc=trim($d['descricao']??'');$cidade=trim($d['cidade']??'');if(!$titulo||!$desc||!$cidade)out(['error'=>'Preencha título, descrição e cidade.'],422);$s=db()->prepare('INSERT INTO oportunidades(marca_id,titulo,tipo,descricao,cidade,data_trabalho) VALUES(?,?,?,?,?,?)');$s->execute([$b['id'],$titulo,trim($d['tipo']??'Editorial'),$desc,$cidade,$d['data_trabalho']?:null]);out(['message'=>'Oportunidade publicada!','id'=>(int)db()->lastInsertId()],201); }
 if(preg_match('#^/api/opportunities/(\d+)/apply$#',$p,$mt)&&$m==='POST'){ $u=need('modelo');$s=db()->prepare('SELECT id FROM modelos WHERE usuario_id=?');$s->execute([$u['id']]);$mo=$s->fetch();if(!$mo)out(['error'=>'Perfil de modelo não encontrado.'],404);try{$s=db()->prepare('INSERT INTO candidaturas(oportunidade_id,modelo_id,mensagem) VALUES(?,?,?)');$s->execute([(int)$mt[1],$mo['id'],trim($d['mensagem']??'')]);}catch(PDOException $e){if($e->getCode()==='23000')out(['error'=>'Você já se candidatou a esta oportunidade.'],409);throw $e;}out(['message'=>'Candidatura enviada!']); }
 if($p==='/api/applications' && $m==='GET'){ $u=need();if($u['tipo']==='modelo'){$s=db()->prepare('SELECT c.*,o.titulo,o.cidade,o.data_trabalho,b.empresa FROM candidaturas c JOIN modelos m ON m.id=c.modelo_id JOIN oportunidades o ON o.id=c.oportunidade_id JOIN marcas b ON b.id=o.marca_id WHERE m.usuario_id=? ORDER BY c.criado_em DESC');$s->execute([$u['id']]);}elseif($u['tipo']==='marca'){$s=db()->prepare('SELECT c.*,o.titulo,u.nome AS modelo_nome,m.cidade,m.altura FROM candidaturas c JOIN oportunidades o ON o.id=c.oportunidade_id JOIN marcas b ON b.id=o.marca_id JOIN modelos m ON m.id=c.modelo_id JOIN usuarios u ON u.id=m.usuario_id WHERE b.usuario_id=? ORDER BY c.criado_em DESC');$s->execute([$u['id']]);}else{$s=db()->query('SELECT c.*,o.titulo,u.nome AS modelo_nome FROM candidaturas c JOIN oportunidades o ON o.id=c.oportunidade_id JOIN modelos m ON m.id=c.modelo_id JOIN usuarios u ON u.id=m.usuario_id ORDER BY c.criado_em DESC');}out(['data'=>$s->fetchAll()]); }
 if($p==='/api/admin/stats'&&$m==='GET'){need('admin');$pdo=db();out(['modelos'=>(int)$pdo->query('SELECT COUNT(*) FROM modelos')->fetchColumn(),'marcas'=>(int)$pdo->query('SELECT COUNT(*) FROM marcas')->fetchColumn(),'oportunidades'=>(int)$pdo->query('SELECT COUNT(*) FROM oportunidades')->fetchColumn(),'candidaturas'=>(int)$pdo->query('SELECT COUNT(*) FROM candidaturas')->fetchColumn()]);}
 out(['error'=>'Rota não encontrada.'],404);
} catch(Throwable $e){error_log((string)$e);out(['error'=>getenv('APP_ENV')==='production'?'Erro interno do servidor.':$e->getMessage()],500);}
