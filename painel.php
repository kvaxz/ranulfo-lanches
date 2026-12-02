<?php
require __DIR__.'/lib.php';
session_name('rlp');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Strict','secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
header('X-Robots-Tag: noindex, nofollow');
header('X-Frame-Options: DENY');
header('Cache-Control: no-store');
if(!empty($_SESSION['u'])){
if(time()-($_SESSION['ult']??0)>28800){$_SESSION=[];session_destroy();session_start();}
else $_SESSION['ult']=time();
}
function js($d,$c=200){http_response_code($c);header('Content-Type: application/json; charset=utf-8');echo json_encode($d,JSON_UNESCAPED_UNICODE);exit;}
function mover($ids,$id,$dir,$tab,$d){
$i=array_search($id,$ids,true);
$j=$i===false?-1:$i+$dir;
if($j<0||$j>=count($ids))return;
[$ids[$i],$ids[$j]]=[$ids[$j],$ids[$i]];
$u=$d->prepare("UPDATE $tab SET ordem=? WHERE id=?");
foreach($ids as $k=>$v)$u->execute([$k+1,$v]);
}
$a=$_GET['a']??'';
if($a==='sair'){$_SESSION=[];session_destroy();header('Location: painel.php');exit;}
$erro='';
if($a==='entrar'&&$_SERVER['REQUEST_METHOD']==='POST'){
usleep(400000);
$em=strtolower(trim($_POST['email']??''));
$st=db()->prepare('SELECT * FROM usuarios WHERE email=?');
$st->execute([$em]);
$u=$st->fetch();
if($u&&$u['bloqueado_ate']&&strtotime($u['bloqueado_ate'])>time()){
$erro='Muitas tentativas. Tente de novo em alguns minutos.';
}elseif($u&&password_verify($_POST['senha']??'',$u['senha'])){
db()->prepare('UPDATE usuarios SET tentativas=0,bloqueado_ate=NULL WHERE id=?')->execute([$u['id']]);
session_regenerate_id(true);
$_SESSION['u']=(int)$u['id'];
$_SESSION['t']=bin2hex(random_bytes(16));
$_SESSION['ult']=time();
header('Location: painel.php');
exit;
}else{
if($u){
$n=$u['tentativas']+1;
db()->prepare('UPDATE usuarios SET tentativas=?,bloqueado_ate=? WHERE id=?')->execute([$n>=5?0:$n,$n>=5?date('Y-m-d H:i:s',time()+900):null,$u['id']]);
}
$erro='E-mail ou senha incorretos.';
}
}
if(empty($_SESSION['u'])){
if($a!==''&&$a!=='entrar')js(['erro'=>'Sessão expirada. Entre de novo.'],401);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="color-scheme" content="dark">
<title>Entrar</title>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Manrope:wght@500;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#0f0f10;--s2:#232326;--ac:#e0661e;--ac2:#ff8a40;--ink:#190c04;--tx:#f4f0ea;--mu:#a29b92;--no:#ff5a4d}
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:grid;place-items:center;background:var(--bg);color:var(--tx);font:500 1rem/1.4 Manrope,system-ui,sans-serif}
form{width:min(22rem,90vw)}
h1{margin:0 0 .3rem;font:400 3rem/.95 Anton,'Arial Narrow',sans-serif;text-transform:uppercase}
p{margin:0 0 1.6rem;color:var(--mu)}
label{display:block;font-size:.85rem;color:var(--mu)}
input{width:100%;font:inherit;color:var(--tx);background:var(--s2);border:.0625rem solid rgba(255,255,255,.1);border-radius:.75rem;padding:.85rem;margin:.3rem 0 1rem;transition:border-color .2s}
input:focus{outline:0;border-color:var(--ac)}
button{width:100%;font:inherit;font-weight:800;background:var(--ac);color:var(--ink);border:0;border-radius:.75rem;padding:.95rem;cursor:pointer;transition:background .2s,transform .15s}
button:hover{background:var(--ac2)}
button:active{transform:scale(.97)}
.er{color:var(--no);font-weight:700;margin:0 0 1rem}
</style>
</head>
<body>
<form method="post" action="painel.php?a=entrar">
<h1>Painel</h1>
<p>Ranulfo Lanches</p>
<?php if($erro): ?><p class="er" role="alert"><?= e($erro) ?></p><?php endif; ?>
<label for="email">E-mail</label>
<input id="email" name="email" type="email" autocomplete="username" required>
<label for="senha">Senha</label>
<input id="senha" name="senha" type="password" autocomplete="current-password" required>
<button>Entrar</button>
</form>
</body>
</html>
<?php
exit;
}
if($a!==''){
if($_SERVER['REQUEST_METHOD']!=='GET'&&!hash_equals($_SESSION['t']??'',$_SERVER['HTTP_X_CSRF']??''))js(['erro'=>'Requisição inválida. Recarregue a página.'],403);
$in=json_decode(file_get_contents('php://input'),true)??[];
$d=db();
$num=function($v){return round((float)str_replace(',','.',(string)$v),2);};
try{
switch($a){
case 'dados':
$cfg=cfg_padrao();
foreach($d->query('SELECT chave,valor FROM config') as $r)$cfg[$r['chave']]=$r['valor'];
js([
'cats'=>$d->query('SELECT id,slug,nome,personaliza FROM categorias ORDER BY ordem,id')->fetchAll(),
'itens'=>$d->query('SELECT id,categoria_id,nome,descricao,preco,codigo,foto,destaque,esgotado,ativo FROM itens ORDER BY ordem,id')->fetchAll(),
'extras'=>$d->query('SELECT id,nome,preco,esgotado FROM extras ORDER BY ordem,id')->fetchAll(),
'cfg'=>$cfg,
'usuarios'=>$d->query('SELECT email FROM usuarios ORDER BY id')->fetchAll(PDO::FETCH_COLUMN),
'csrf'=>$_SESSION['t'],
]);
case 'item':
$id=(int)($in['id']??0);
$nome=mb_substr(trim($in['nome']??''),0,120);
$desc=mb_substr(trim($in['descricao']??''),0,400);
$preco=$num($in['preco']??0);
$cat=(int)($in['categoria_id']??0);
$cod=($in['codigo']??'')!==''?(int)$in['codigo']:null;
$dest=max(0,min(2,(int)($in['destaque']??0)));
$ativo=!empty($in['ativo'])?1:0;
$esg=!empty($in['esgotado'])?1:0;
if($nome===''||$preco<0||$preco>9999||!$cat)js(['erro'=>'Preencha nome, preço e categoria.'],422);
if($id){
$d->prepare('UPDATE itens SET categoria_id=?,nome=?,descricao=?,preco=?,codigo=?,destaque=?,esgotado=?,ativo=? WHERE id=?')->execute([$cat,$nome,$desc,$preco,$cod,$dest,$esg,$ativo,$id]);
}else{
$o=$d->prepare('SELECT COALESCE(MAX(ordem),0)+1 FROM itens WHERE categoria_id=?');
$o->execute([$cat]);
$d->prepare('INSERT INTO itens (categoria_id,nome,descricao,preco,codigo,destaque,esgotado,ativo,ordem) VALUES (?,?,?,?,?,?,?,?,?)')->execute([$cat,$nome,$desc,$preco,$cod,$dest,$esg,$ativo,$o->fetchColumn()]);
$id=(int)$d->lastInsertId();
}
if($dest===2)$d->prepare('UPDATE itens SET destaque=1 WHERE destaque=2 AND id<>?')->execute([$id]);
menu_gravar();
js(['ok'=>1,'id'=>$id]);
case 'item_flag':
$c=$in['campo']??'';
if(!in_array($c,['esgotado','ativo','destaque'],true))js(['erro'=>'Campo inválido.'],422);
$d->prepare("UPDATE itens SET $c=? WHERE id=?")->execute([!empty($in['valor'])?1:0,(int)($in['id']??0)]);
menu_gravar();
js(['ok'=>1]);
case 'item_mover':
$id=(int)($in['id']??0);
$s=$d->prepare('SELECT id FROM itens WHERE categoria_id=(SELECT categoria_id FROM itens WHERE id=?) ORDER BY ordem,id');
$s->execute([$id]);
mover(array_map('intval',$s->fetchAll(PDO::FETCH_COLUMN)),$id,(int)($in['dir']??0)<0?-1:1,'itens',$d);
menu_gravar();
js(['ok'=>1]);
case 'item_excluir':
$id=(int)($in['id']??0);
$s=$d->prepare('SELECT foto FROM itens WHERE id=?');
$s->execute([$id]);
$f=$s->fetchColumn();
$d->prepare('DELETE FROM itens WHERE id=?')->execute([$id]);
if($f&&strpos($f,'fotos/')===0&&is_file(__DIR__.'/'.$f))@unlink(__DIR__.'/'.$f);
menu_gravar();
js(['ok'=>1]);
case 'foto':
$id=(int)($_POST['id']??0);
$f=$_FILES['f']??null;
if(!$id||!$f||$f['error']!==UPLOAD_ERR_OK)js(['erro'=>'Escolha uma foto.'],422);
$inf=@getimagesize($f['tmp_name']);
if(!$inf||!in_array($inf[2],[IMAGETYPE_JPEG,IMAGETYPE_PNG,IMAGETYPE_WEBP],true)||$f['size']>12000000)js(['erro'=>'Use uma foto JPG, PNG ou WebP de até 12 MB.'],422);
$im=$inf[2]===IMAGETYPE_JPEG?@imagecreatefromjpeg($f['tmp_name']):($inf[2]===IMAGETYPE_PNG?@imagecreatefrompng($f['tmp_name']):@imagecreatefromwebp($f['tmp_name']));
if(!$im)js(['erro'=>'Não foi possível ler a foto.'],422);
if($inf[2]===IMAGETYPE_JPEG&&function_exists('exif_read_data')){
$x=@exif_read_data($f['tmp_name']);
$or=$x['Orientation']??1;
if($or==3)$im=imagerotate($im,180,0);
elseif($or==6)$im=imagerotate($im,-90,0);
elseif($or==8)$im=imagerotate($im,90,0);
}
if(imagesx($im)>1000)$im=imagescale($im,1000);
$bg=imagecreatetruecolor(imagesx($im),imagesy($im));
imagefill($bg,0,0,imagecolorallocate($bg,24,24,26));
imagecopy($bg,$im,0,0,0,0,imagesx($im),imagesy($im));
@mkdir(__DIR__.'/fotos',0755,true);
$nome='fotos/'.$id.'-'.time().'.jpg';
imagejpeg($bg,__DIR__.'/'.$nome,82);
$s=$d->prepare('SELECT foto FROM itens WHERE id=?');
$s->execute([$id]);
$old=$s->fetchColumn();
if($old&&strpos($old,'fotos/')===0&&is_file(__DIR__.'/'.$old))@unlink(__DIR__.'/'.$old);
$d->prepare('UPDATE itens SET foto=? WHERE id=?')->execute([$nome,$id]);
menu_gravar();
js(['ok'=>1,'foto'=>$nome]);
case 'foto_remover':
$id=(int)($in['id']??0);
$s=$d->prepare('SELECT foto FROM itens WHERE id=?');
$s->execute([$id]);
$old=$s->fetchColumn();
if($old&&strpos($old,'fotos/')===0&&is_file(__DIR__.'/'.$old))@unlink(__DIR__.'/'.$old);
$d->prepare('UPDATE itens SET foto=NULL WHERE id=?')->execute([$id]);
menu_gravar();
js(['ok'=>1]);
case 'extra':
$id=(int)($in['id']??0);
$nome=mb_substr(trim($in['nome']??''),0,80);
$preco=$num($in['preco']??0);
if($nome===''||$preco<0||$preco>9999)js(['erro'=>'Preencha nome e preço.'],422);
if($id)$d->prepare('UPDATE extras SET nome=?,preco=? WHERE id=?')->execute([$nome,$preco,$id]);
else{
$o=(int)$d->query('SELECT COALESCE(MAX(ordem),0)+1 FROM extras')->fetchColumn();
$d->prepare('INSERT INTO extras (nome,preco,ordem) VALUES (?,?,?)')->execute([$nome,$preco,$o]);
}
menu_gravar();
js(['ok'=>1]);
case 'extra_flag':
$d->prepare('UPDATE extras SET esgotado=? WHERE id=?')->execute([!empty($in['valor'])?1:0,(int)($in['id']??0)]);
menu_gravar();
js(['ok'=>1]);
case 'extra_mover':
$s=$d->query('SELECT id FROM extras ORDER BY ordem,id');
mover(array_map('intval',$s->fetchAll(PDO::FETCH_COLUMN)),(int)($in['id']??0),(int)($in['dir']??0)<0?-1:1,'extras',$d);
menu_gravar();
js(['ok'=>1]);
case 'extra_excluir':
$d->prepare('DELETE FROM extras WHERE id=?')->execute([(int)($in['id']??0)]);
menu_gravar();
js(['ok'=>1]);
case 'cat':
$id=(int)($in['id']??0);
$nome=mb_substr(trim($in['nome']??''),0,60);
$p=!empty($in['personaliza'])?1:0;
if($nome==='')js(['erro'=>'Escreva o nome da categoria.'],422);
if($id)$d->prepare('UPDATE categorias SET nome=?,personaliza=? WHERE id=?')->execute([$nome,$p,$id]);
else{
$sl=trim(preg_replace('/[^a-z0-9]+/','-',strtolower(@iconv('UTF-8','ASCII//TRANSLIT',$nome)?:$nome)),'-')?:'cat';
$c=$d->prepare('SELECT COUNT(*) FROM categorias WHERE slug=?');
$c->execute([$sl]);
if($c->fetchColumn())$sl.='-'.time();
$o=(int)$d->query('SELECT COALESCE(MAX(ordem),0)+1 FROM categorias')->fetchColumn();
$d->prepare('INSERT INTO categorias (slug,nome,ordem,personaliza) VALUES (?,?,?,?)')->execute([$sl,$nome,$o,$p]);
}
menu_gravar();
js(['ok'=>1]);
case 'config':
$ok=['whatsapp','pix','endereco','mapa','aviso','pausado','pausa_msg','maio_gratis','maio_preco','maio_max','sug_bebida','horarios'];
$u=$d->prepare('INSERT INTO config (chave,valor) VALUES (?,?) ON DUPLICATE KEY UPDATE valor=VALUES(valor)');
foreach($in as $k=>$v){
if(!in_array($k,$ok,true))continue;
if($k==='whatsapp'){$v=preg_replace('/\D/','',(string)$v);if($v!==''&&strlen($v)<=11)$v='55'.$v;}
elseif($k==='pausado')$v=$v?'1':'0';
elseif($k==='maio_gratis'||$k==='maio_max')$v=(string)max(0,(int)$v);
elseif($k==='maio_preco')$v=(string)max(0,$num($v));
elseif($k==='mapa'){$v=trim((string)$v);if($v!==''&&strpos($v,'https://')!==0)continue;}
elseif($k==='horarios'){
$h=[];
for($i=0;$i<7;$i++){
$x=$v[$i]??null;
$h[]=is_array($x)&&preg_match('/^\d\d:\d\d$/',$x['ab']??'')&&preg_match('/^\d\d:\d\d$/',$x['fe']??'')?['ab'=>$x['ab'],'fe'=>$x['fe']]:null;
}
$v=json_encode($h);
}else $v=mb_substr(trim((string)$v),0,300);
$u->execute([$k,$v]);
}
menu_gravar();
js(['ok'=>1]);
case 'senha':
$s=$d->prepare('SELECT senha FROM usuarios WHERE id=?');
$s->execute([$_SESSION['u']]);
if(!password_verify($in['atual']??'',(string)$s->fetchColumn()))js(['erro'=>'Senha atual incorreta.'],422);
if(strlen($in['nova']??'')<8)js(['erro'=>'A nova senha precisa de 8 caracteres ou mais.'],422);
$d->prepare('UPDATE usuarios SET senha=? WHERE id=?')->execute([password_hash($in['nova'],PASSWORD_DEFAULT),$_SESSION['u']]);
js(['ok'=>1]);
case 'usuario':
$em=strtolower(trim($in['email']??''));
if(!filter_var($em,FILTER_VALIDATE_EMAIL)||strlen($in['senha']??'')<8)js(['erro'=>'Use um e-mail válido e senha com 8 caracteres ou mais.'],422);
try{$d->prepare('INSERT INTO usuarios (email,senha) VALUES (?,?)')->execute([$em,password_hash($in['senha'],PASSWORD_DEFAULT)]);}
catch(Throwable $x){js(['erro'=>'Esse e-mail já está cadastrado.'],422);}
js(['ok'=>1]);
default:
js(['erro'=>'Ação desconhecida.'],404);
}
}catch(Throwable $x){
js(['erro'=>'Erro ao salvar. Tente de novo.'],500);
}
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="color-scheme" content="dark">
<title>Painel</title>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Manrope:wght@500;700;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#0f0f10;--s1:#18181a;--s2:#232326;--ac:#e0661e;--ac2:#ff8a40;--ink:#190c04;--tx:#f4f0ea;--mu:#a29b92;--ln:rgba(255,255,255,.1);--no:#ff5a4d;--ok:#4cd964;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
*{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
body{margin:0;background:var(--bg);color:var(--tx);font:500 1rem/1.4 Manrope,system-ui,sans-serif;padding-bottom:5rem}
button{font:inherit;color:inherit;cursor:pointer;border:0;background:none;padding:0}
.dsp{font-family:Anton,'Arial Narrow',sans-serif;font-weight:400;text-transform:uppercase}
.col{max-width:40rem;margin-inline:auto}
.tp{position:sticky;top:env(safe-area-inset-top,0px);z-index:10;background:var(--bg);border-bottom:.0625rem solid var(--ln)}
.tp .col{display:flex;flex-wrap:wrap;align-items:center;gap:.6rem 1rem;padding:.7rem 1rem 0}
.tp b{font:400 1.5rem/1 Anton,sans-serif;text-transform:uppercase}
.tp .n{flex:1;color:var(--mu);font-size:.9rem}
.tp a{color:var(--mu);font-size:.85rem;font-weight:700}
.tb{flex-basis:100%;display:flex;gap:1.3rem;overflow-x:auto;margin:0 -1rem;padding:0 1rem;scrollbar-width:none}
.tb button{flex:none;padding:.8rem 0;color:var(--mu);font-weight:800;border-bottom:.18rem solid transparent;transition:color .2s,border-color .2s}
.tb button.on{color:var(--tx);border-color:var(--ac)}
.sw{display:flex;align-items:center;gap:.5rem;font-size:.82rem;color:var(--mu);cursor:pointer}
.sw input{appearance:none;flex:none;width:2.4rem;height:1.4rem;margin:0;border-radius:1rem;background:var(--s2);border:.0625rem solid var(--ln);position:relative;cursor:pointer;transition:background .2s,border-color .2s}
.sw input::after{content:"";position:absolute;top:.14rem;left:.14rem;width:1.05rem;height:1.05rem;border-radius:50%;background:var(--mu);transition:transform .2s,background .2s}
.sw input:checked{background:var(--ac);border-color:var(--ac)}
.sw input:checked::after{transform:translateX(1rem);background:var(--ink)}
.pz input:checked{background:var(--no);border-color:var(--no)}
.pz{color:var(--tx);font-weight:700}
main{padding:1rem 0}
h2{display:flex;align-items:center;justify-content:space-between;margin:1.6rem 1rem .3rem;font:400 1.7rem/1 Anton,sans-serif;text-transform:uppercase}
h3{margin:0;font-size:1.02rem}
.mu{color:var(--mu)}
.rw{display:flex;align-items:center;gap:.8rem;padding:.85rem 1rem;border-bottom:.0625rem solid var(--ln);cursor:pointer;transition:background .2s}
.rw:hover{background:var(--s1)}
.rw .tx{flex:1;min-width:0}
.rw small{display:block;color:var(--mu);font-size:.82rem}
.pr{color:var(--ac2);font:400 1.1rem/1 Anton,sans-serif;letter-spacing:.02em}
.tag{display:inline-block;margin-right:.4rem;color:var(--ac2);font-weight:700}
.off .tx{opacity:.5}
.bar2{display:flex;gap:.6rem;padding:0 1rem}
.bar2 .fi{margin:0;flex:1}
.fi{width:100%;font:inherit;color:var(--tx);background:var(--s2);border:.0625rem solid var(--ln);border-radius:.75rem;padding:.7rem;margin:.25rem 0 .9rem;transition:border-color .2s}
.fi:focus{outline:0;border-color:var(--ac)}
select.fi option{background:var(--s2)}
.lb{display:block;font-size:.82rem;font-weight:700;color:var(--mu)}
.b{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;background:var(--ac);color:var(--ink);font-weight:800;padding:.75rem 1.1rem;border-radius:.75rem;transition:background .2s,transform .15s}
.b:hover{background:var(--ac2)}
.b:active{transform:scale(.97)}
.b.g{background:var(--s2);color:var(--tx)}
.b.r{background:none;color:var(--no);padding-inline:.4rem}
.b.w{width:100%}
.ln{color:var(--mu);font:700 .82rem Manrope,sans-serif;text-transform:none;padding:.3rem .5rem}
.ov{position:fixed;inset:0;z-index:40;background:rgba(0,0,0,.7);opacity:0;pointer-events:none;transition:opacity .25s}
.ov.on{opacity:1;pointer-events:auto}
.sh{position:absolute;left:0;right:0;bottom:0;max-width:40rem;margin-inline:auto;max-height:92%;overflow-y:auto;background:var(--s1);border-radius:1.25rem 1.25rem 0 0;padding:1.4rem 1.1rem calc(1.4rem + env(safe-area-inset-bottom,0px));transform:translateY(100%);transition:transform .35s cubic-bezier(.2,.85,.25,1)}
.ov.on .sh{transform:none}
.sh h2{margin:0 0 1rem}
.cl{position:absolute;top:.9rem;right:.9rem;padding:.5rem .7rem;color:var(--mu);font-weight:800}
.g2{display:grid;grid-template-columns:1fr 1fr;gap:.8rem}
.chk{display:flex;flex-wrap:wrap;gap:.8rem 1.4rem;margin:.2rem 0 1rem}
.ph{display:flex;align-items:center;gap:.8rem;margin-bottom:1rem}
.ph img{width:5rem;height:5rem;object-fit:cover;border-radius:.75rem}
.acts{display:flex;gap:.6rem;flex-wrap:wrap;margin-top:.4rem}
.sec{margin:0 1rem}
.hr{display:grid;grid-template-columns:5.5rem 1fr 1fr;gap:.6rem;align-items:center;margin-bottom:.5rem}
.hr .fi{margin:0;padding:.55rem}
.ts{position:fixed;left:50%;bottom:calc(1.2rem + env(safe-area-inset-bottom,0px));z-index:60;background:var(--tx);color:var(--ink);padding:.6rem 1.1rem;border-radius:2rem;font-weight:800;opacity:0;transform:translate(-50%,.6rem);transition:opacity .25s,transform .25s;pointer-events:none}
.ts.on{opacity:1;transform:translate(-50%,0)}
.ts.er{background:var(--no);color:#fff}
:focus-visible{outline:.15rem solid var(--ac2);outline-offset:.15rem;border-radius:.4rem}
@media (prefers-reduced-motion:reduce){*{transition:none!important}}
</style>
</head>
<body>
<header class="tp"><div class="col">
<b>Painel</b><span class="n">Ranulfo Lanches</span>
<label class="sw pz"><input type="checkbox" id="pz"><span>Pausar pedidos</span></label>
<a href="index.php" target="_blank" rel="noopener">Ver site</a>
<nav class="tb" id="tb">
<button data-tab="cardapio">Cardápio</button>
<button data-tab="extras">Adicionais</button>
<button data-tab="loja">Loja</button>
<button data-tab="conta">Conta</button>
</nav>
</div></header>
<main class="col" id="m"></main>
<div class="ov" id="ov"><div class="sh" id="sh"></div></div>
<div class="ts" id="ts"></div>
<script>
let D=null,tab='cardapio',csrf='',busca='',cur=null;
const $=id=>document.getElementById(id);
const esc=s=>String(s??'').replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const norm=s=>String(s).toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
const money=n=>'R$ '+Number(n).toFixed(2).replace('.',',');
const DIAS=[[1,'Segunda'],[2,'Terça'],[3,'Quarta'],[4,'Quinta'],[5,'Sexta'],[6,'Sábado'],[0,'Domingo']];
function toast(t,er){const e=$('ts');e.textContent=t;e.className='ts on'+(er?' er':'');clearTimeout(toast.t);toast.t=setTimeout(()=>e.classList.remove('on'),2200)}
async function api(a,body,form){
const o={method:body||form?'POST':'GET',headers:{'X-CSRF':csrf}};
if(form)o.body=form;
else if(body){o.body=JSON.stringify(body);o.headers['Content-Type']='application/json'}
try{
const r=await fetch('painel.php?a='+a,o);
if(r.status===401){location.reload();return null}
const j=await r.json();
if(j.erro){toast(j.erro,1);return null}
return j;
}catch(x){toast('Sem conexão. Tente de novo.',1);return null}
}
async function load(){
const j=await api('dados');
if(!j)return;
D=j;csrf=j.csrf;
const y=scrollY;
render();
scrollTo(0,y);
}
function render(){
document.querySelectorAll('#tb button').forEach(b=>b.classList.toggle('on',b.dataset.tab===tab));
$('pz').checked=D.cfg.pausado==='1';
$('m').innerHTML=tab==='cardapio'?vCardapio():tab==='extras'?vExtras():tab==='loja'?vLoja():vConta();
if(tab==='cardapio')lista();
}
const Rw=i=>`<div class="rw${i.ativo==1?'':' off'}" data-edit="${i.id}"><div class="tx"><h3>${esc(i.nome)}</h3><small>${i.destaque>0?`<span class="tag">${i.destaque==2?'Destaque principal':'Destaque'}</span>`:''}${i.ativo==1?'':'<span class="tag">Oculto</span>'}${i.foto?'<span class="tag">Foto</span>':''}</small></div><span class="pr">${money(i.preco)}</span><label class="sw" data-stop><input type="checkbox" data-flag="esgotado" data-id="${i.id}"${i.esgotado==1?' checked':''}><span>Esgotado</span></label></div>`;
function vCardapio(){
return `<div class="bar2"><input class="fi" id="bq" placeholder="Buscar item" value="${esc(busca)}" aria-label="Buscar item"><button class="b" data-novo>Novo item</button></div><div id="lista"></div><div class="sec"><button class="b g w" data-ncat>Nova categoria</button></div>`;
}
function lista(){
const q=norm(busca);
$('lista').innerHTML=D.cats.map(c=>{
const l=D.itens.filter(i=>i.categoria_id==c.id&&(!q||norm(i.nome).includes(q)));
if(q&&!l.length)return '';
return `<h2>${esc(c.nome)}<button class="ln" data-cat="${c.id}">Editar categoria</button></h2>`+(l.length?l.map(Rw).join(''):'<p class="mu sec">Nenhum item.</p>');
}).join('');
}
function vExtras(){
return `<div class="bar2"><button class="b w" data-nex>Novo adicional</button></div><p class="mu sec">Valem para os itens de categorias que permitem personalizar (hoje, os lanches).</p>`+D.extras.map(x=>`<div class="rw" data-ex="${x.id}"><div class="tx"><h3>${esc(x.nome)}</h3></div><span class="pr">${money(x.preco)}</span><label class="sw" data-stop><input type="checkbox" data-xflag data-id="${x.id}"${x.esgotado==1?' checked':''}><span>Esgotado</span></label></div>`).join('');
}
function vLoja(){
const c=D.cfg,h=JSON.parse(c.horarios);
const beb=D.itens.filter(i=>D.cats.find(k=>k.id==i.categoria_id&&k.slug==='bebidas'));
return `<div class="sec">
<h2 style="margin-inline:0">Avisos</h2>
<label class="lb" for="l_av">Aviso no topo do site (deixe vazio para não mostrar)</label>
<input class="fi" id="l_av" value="${esc(c.aviso)}" placeholder="Ex.: Hoje sem entrega">
<label class="lb" for="l_pm">Mensagem quando os pedidos estão pausados</label>
<input class="fi" id="l_pm" value="${esc(c.pausa_msg)}">
<h2 style="margin-inline:0">Horário</h2>
${DIAS.map(([d,n])=>{const x=h[d];return `<div class="hr"><label class="sw"><input type="checkbox" id="h${d}"${x?' checked':''}><span>${n}</span></label><input class="fi" type="time" id="a${d}" value="${x?x.ab:'18:00'}" aria-label="Abre ${n}"><input class="fi" type="time" id="f${d}" value="${x?x.fe:'00:00'}" aria-label="Fecha ${n}"></div>`}).join('')}
<p class="mu">Se o horário de fechar for menor que o de abrir, vale para depois da meia-noite.</p>
<h2 style="margin-inline:0">Maionese caseira</h2>
<div class="g2"><div><label class="lb" for="l_mg">Grátis por lanche</label><input class="fi" id="l_mg" inputmode="numeric" value="${esc(c.maio_gratis)}"></div><div><label class="lb" for="l_mm">Máximo por lanche</label><input class="fi" id="l_mm" inputmode="numeric" value="${esc(c.maio_max)}"></div></div>
<label class="lb" for="l_mp">Preço de cada extra (R$)</label>
<input class="fi" id="l_mp" inputmode="decimal" value="${esc(String(c.maio_preco).replace('.',','))}">
<h2 style="margin-inline:0">Sugestão no carrinho</h2>
<label class="lb" for="l_sb">Bebida sugerida</label>
<select class="fi" id="l_sb">${beb.map(i=>`<option${i.nome===c.sug_bebida?' selected':''}>${esc(i.nome)}</option>`).join('')}</select>
<h2 style="margin-inline:0">Contato</h2>
<label class="lb" for="l_wa">WhatsApp que recebe os pedidos (com DDD)</label>
<input class="fi" id="l_wa" inputmode="tel" value="${esc(c.whatsapp)}">
<label class="lb" for="l_px">Chave Pix (aparece na entrega)</label>
<input class="fi" id="l_px" value="${esc(c.pix)}">
<label class="lb" for="l_en">Endereço (texto curto)</label>
<input class="fi" id="l_en" value="${esc(c.endereco)}">
<label class="lb" for="l_mapa">Link do mapa</label>
<input class="fi" id="l_mapa" value="${esc(c.mapa)}">
<button class="b w" data-loja>Salvar alterações</button>
</div>`;
}
function vConta(){
return `<div class="sec">
<h2 style="margin-inline:0">Trocar senha</h2>
<label class="lb" for="s_a">Senha atual</label><input class="fi" id="s_a" type="password" autocomplete="current-password">
<label class="lb" for="s_n">Nova senha (mínimo 8 caracteres)</label><input class="fi" id="s_n" type="password" autocomplete="new-password">
<button class="b w" data-senha>Trocar senha</button>
<h2 style="margin-inline:0">Administradores</h2>
<p class="mu">${D.usuarios.map(esc).join('<br>')}</p>
<label class="lb" for="u_e">Novo e-mail</label><input class="fi" id="u_e" type="email" autocomplete="off">
<label class="lb" for="u_s">Senha (mínimo 8 caracteres)</label><input class="fi" id="u_s" type="password" autocomplete="new-password">
<button class="b g w" data-user>Adicionar administrador</button>
<p style="margin-top:2rem"><a class="b g w" href="painel.php?a=sair">Sair</a></p>
</div>`;
}
function abrir(h){$('sh').innerHTML=h;$('ov').classList.add('on')}
function fechar(){$('ov').classList.remove('on')}
function fItem(i){
const n=!i;
i=i||{id:0,categoria_id:D.cats[0].id,nome:'',descricao:'',preco:'',codigo:'',foto:null,destaque:0,esgotado:0,ativo:1};
cur=n?null:i;
return `<button class="cl" data-close>Fechar</button><h2>${n?'Novo item':'Editar item'}</h2>
<input type="hidden" id="i_id" value="${i.id}">
<label class="lb" for="i_nome">Nome</label><input class="fi" id="i_nome" value="${esc(i.nome)}">
<label class="lb" for="i_desc">Descrição</label><textarea class="fi" id="i_desc" rows="3">${esc(i.descricao)}</textarea>
<div class="g2"><div><label class="lb" for="i_preco">Preço (R$)</label><input class="fi" id="i_preco" inputmode="decimal" value="${i.preco===''?'':Number(i.preco).toFixed(2).replace('.',',')}"></div><div><label class="lb" for="i_cod">Nº no cardápio</label><input class="fi" id="i_cod" inputmode="numeric" value="${i.codigo??''}"></div></div>
<label class="lb" for="i_cat">Categoria</label><select class="fi" id="i_cat">${D.cats.map(c=>`<option value="${c.id}"${c.id==i.categoria_id?' selected':''}>${esc(c.nome)}</option>`).join('')}</select>
<label class="lb" for="i_dest">Destaque no site</label><select class="fi" id="i_dest"><option value="0"${i.destaque==0?' selected':''}>Não</option><option value="1"${i.destaque==1?' selected':''}>Sim</option><option value="2"${i.destaque==2?' selected':''}>Principal (bloco grande)</option></select>
<div class="chk"><label class="sw"><input type="checkbox" id="i_ativo"${i.ativo==1?' checked':''}><span>Visível no site</span></label><label class="sw"><input type="checkbox" id="i_esg"${i.esgotado==1?' checked':''}><span>Esgotado</span></label></div>
${n?'<p class="mu">Salve o item para poder adicionar a foto.</p>':`<span class="lb">Foto</span><div class="ph">${i.foto?`<img src="${esc(i.foto)}" alt="">`:''}<input type="file" id="i_foto" accept="image/*">${i.foto?'<button class="b r" data-fr>Remover</button>':''}</div>`}
<button class="b w" data-salvar>Salvar</button>
${n?'':`<div class="acts"><button class="b g" data-mv="-1">Subir na lista</button><button class="b g" data-mv="1">Descer na lista</button><button class="b r" data-del>Excluir item</button></div>`}`;
}
function fExtra(x){
const n=!x;
x=x||{id:0,nome:'',preco:''};
cur=n?null:x;
return `<button class="cl" data-close>Fechar</button><h2>${n?'Novo adicional':'Editar adicional'}</h2>
<input type="hidden" id="x_id" value="${x.id}">
<label class="lb" for="x_nome">Nome</label><input class="fi" id="x_nome" value="${esc(x.nome)}">
<label class="lb" for="x_preco">Preço (R$)</label><input class="fi" id="x_preco" inputmode="decimal" value="${x.preco===''?'':Number(x.preco).toFixed(2).replace('.',',')}">
<button class="b w" data-xsalvar>Salvar</button>
${n?'':`<div class="acts"><button class="b g" data-xmv="-1">Subir na lista</button><button class="b g" data-xmv="1">Descer na lista</button><button class="b r" data-xdel>Excluir</button></div>`}`;
}
function fCat(c){
c=c||{id:0,nome:'',personaliza:0};
return `<button class="cl" data-close>Fechar</button><h2>${c.id?'Editar categoria':'Nova categoria'}</h2>
<input type="hidden" id="c_id" value="${c.id}">
<label class="lb" for="c_nome">Nome</label><input class="fi" id="c_nome" value="${esc(c.nome)}">
<div class="chk"><label class="sw"><input type="checkbox" id="c_p"${c.personaliza==1?' checked':''}><span>Permite adicionais e maionese</span></label></div>
<button class="b w" data-csalvar>Salvar</button>`;
}
async function feito(j,m){if(j){fechar();toast(m);await load()}}
async function salvarItem(){
const b={id:+$('i_id').value,nome:$('i_nome').value,descricao:$('i_desc').value,preco:$('i_preco').value,codigo:$('i_cod').value,categoria_id:+$('i_cat').value,destaque:+$('i_dest').value,ativo:$('i_ativo').checked?1:0,esgotado:$('i_esg').checked?1:0};
const p=parseFloat(String(b.preco).replace(',','.'));
if(isNaN(p)||p<0){toast('Preço inválido.',1);return}
if(cur&&Math.abs(p-cur.preco)>0.001&&!confirm(`Alterar o preço de "${cur.nome}" de ${money(cur.preco)} para ${money(p)}?`))return;
feito(await api('item',b),'Item salvo');
}
function coletar(){
const h=[];
for(let d=0;d<7;d++)h[d]=$('h'+d).checked?{ab:$('a'+d).value,fe:$('f'+d).value}:null;
return {aviso:$('l_av').value,pausa_msg:$('l_pm').value,horarios:h,maio_gratis:$('l_mg').value,maio_max:$('l_mm').value,maio_preco:$('l_mp').value,sug_bebida:$('l_sb').value,whatsapp:$('l_wa').value,pix:$('l_px').value,endereco:$('l_en').value,mapa:$('l_mapa').value};
}
document.addEventListener('click',async e=>{
const t=e.target;
const tb=t.closest('[data-tab]');
if(tb){tab=tb.dataset.tab;render();scrollTo(0,0);return}
if(t.closest('[data-stop]'))return;
if(t.closest('[data-close]')||t===$('ov')){fechar();return}
const ed=t.closest('[data-edit]');
if(ed){abrir(fItem(D.itens.find(i=>i.id==ed.dataset.edit)));return}
if(t.closest('[data-novo]')){abrir(fItem(null));return}
const ex=t.closest('[data-ex]');
if(ex){abrir(fExtra(D.extras.find(x=>x.id==ex.dataset.ex)));return}
if(t.closest('[data-nex]')){abrir(fExtra(null));return}
const ct=t.closest('[data-cat]');
if(ct){abrir(fCat(D.cats.find(c=>c.id==ct.dataset.cat)));return}
if(t.closest('[data-ncat]')){abrir(fCat(null));return}
if(t.closest('[data-salvar]'))return salvarItem();
if(t.closest('[data-del]')){if(confirm(`Excluir "${cur.nome}"? Não dá para desfazer. Para só tirar do site, desmarque "Visível no site".`))feito(await api('item_excluir',{id:cur.id}),'Item excluído');return}
const mv=t.closest('[data-mv]');
if(mv){const j=await api('item_mover',{id:cur.id,dir:+mv.dataset.mv});if(j){toast('Ordem atualizada');await load()}return}
if(t.closest('[data-fr]')){feito(await api('foto_remover',{id:cur.id}),'Foto removida');return}
if(t.closest('[data-xsalvar]')){feito(await api('extra',{id:+$('x_id').value,nome:$('x_nome').value,preco:$('x_preco').value}),'Adicional salvo');return}
if(t.closest('[data-xdel]')){if(confirm(`Excluir "${cur.nome}"?`))feito(await api('extra_excluir',{id:cur.id}),'Adicional excluído');return}
const xm=t.closest('[data-xmv]');
if(xm){const j=await api('extra_mover',{id:cur.id,dir:+xm.dataset.xmv});if(j){toast('Ordem atualizada');await load()}return}
if(t.closest('[data-csalvar]')){feito(await api('cat',{id:+$('c_id').value,nome:$('c_nome').value,personaliza:$('c_p').checked?1:0}),'Categoria salva');return}
if(t.closest('[data-loja]')){const j=await api('config',coletar());if(j){toast('Alterações salvas');await load()}return}
if(t.closest('[data-senha]')){const j=await api('senha',{atual:$('s_a').value,nova:$('s_n').value});if(j){toast('Senha trocada');$('s_a').value=$('s_n').value=''}return}
if(t.closest('[data-user]')){const j=await api('usuario',{email:$('u_e').value,senha:$('u_s').value});if(j){toast('Administrador adicionado');await load()}return}
});
document.addEventListener('change',async e=>{
const t=e.target;
if(t.dataset.flag){const j=await api('item_flag',{id:+t.dataset.id,campo:t.dataset.flag,valor:t.checked?1:0});if(j)toast(t.checked?'Marcado como esgotado':'Voltou ao cardápio');await load();return}
if(t.hasAttribute('data-xflag')){const j=await api('extra_flag',{id:+t.dataset.id,valor:t.checked?1:0});if(j)toast(t.checked?'Adicional esgotado':'Adicional disponível');await load();return}
if(t.id==='i_foto'&&t.files[0]&&cur){
const f=new FormData();f.append('id',cur.id);f.append('f',t.files[0]);
toast('Enviando foto...');
const j=await api('foto',null,f);
if(j){fechar();toast('Foto salva');await load()}
}
});
document.addEventListener('input',e=>{if(e.target.id==='bq'){busca=e.target.value;lista()}});
$('pz').onchange=async()=>{
const j=await api('config',{pausado:$('pz').checked?1:0});
if(j)toast($('pz').checked?'Pedidos pausados':'Pedidos reativados');
await load();
};
load();
</script>
</body>
</html>
