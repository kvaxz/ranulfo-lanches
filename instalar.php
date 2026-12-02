<?php
require __DIR__.'/lib.php';
$msg='';
$form=true;
try{
$d=db();
$t=$d->query("SHOW TABLES LIKE 'usuarios'")->fetchColumn();
if(!$t){
foreach(preg_split('/;\s*\n/',file_get_contents(__DIR__.'/db.sql')) as $q){
if(trim($q)!=='')$d->exec($q);
}
}
$n=(int)$d->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
if($n>0){
$msg='Instalação já concluída. Apague os arquivos instalar.php e db.sql do servidor.';
$form=false;
}elseif($_SERVER['REQUEST_METHOD']==='POST'){
$em=strtolower(trim($_POST['email']??''));
$se=$_POST['senha']??'';
if(!filter_var($em,FILTER_VALIDATE_EMAIL))$msg='E-mail inválido.';
elseif(strlen($se)<8)$msg='A senha precisa de 8 caracteres ou mais.';
else{
$d->prepare('INSERT INTO usuarios (email,senha) VALUES (?,?)')->execute([$em,password_hash($se,PASSWORD_DEFAULT)]);
menu_gravar();
$form=false;
$msg='Pronto. Apague instalar.php e db.sql do servidor e entre em painel.php.';
}
}
}catch(Throwable $x){
$msg='Não foi possível conectar ao banco. Confira os dados em config.php.';
$form=false;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Instalação</title>
<style>
:root{--bg:#0f0f10;--ac:#e0661e;--tx:#f4f0ea;--mu:#a29b92}
body{margin:0;min-height:100vh;display:grid;place-items:center;background:var(--bg);color:var(--tx);font:500 1rem/1.4 system-ui,sans-serif}
form,div.c{width:min(22rem,90vw)}
h1{font-size:1.6rem;margin:0 0 1rem}
label{display:block;font-size:.85rem;color:var(--mu)}
input{width:100%;font:inherit;color:var(--tx);background:#232326;border:.0625rem solid #3a3a3e;border-radius:.75rem;padding:.8rem;margin:.3rem 0 1rem}
button{width:100%;font:inherit;font-weight:800;background:var(--ac);color:#190c04;border:0;border-radius:.75rem;padding:.9rem;cursor:pointer}
p{color:var(--mu)}
</style>
</head>
<body>
<?php if(!$form): ?>
<div class="c"><h1>Instalação</h1><p><?= e($msg) ?></p></div>
<?php else: ?>
<form method="post">
<h1>Criar administrador</h1>
<?php if($msg): ?><p><?= e($msg) ?></p><?php endif; ?>
<label for="email">E-mail</label>
<input id="email" name="email" type="email" autocomplete="username" required>
<label for="senha">Senha (mínimo 8 caracteres)</label>
<input id="senha" name="senha" type="password" autocomplete="new-password" required minlength="8">
<button>Criar e concluir</button>
</form>
<?php endif; ?>
</body>
</html>
