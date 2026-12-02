<?php
function db(){
static $p;
if(!$p){
$c=require __DIR__.'/config.php';
$p=new PDO('mysql:host='.$c['host'].';dbname='.$c['banco'].';charset=utf8mb4',$c['usuario'],$c['senha'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
}
return $p;
}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function cfg_padrao(){
return [
'whatsapp'=>'5567991778899',
'pix'=>'',
'endereco'=>'Rua Spipe Calarge, Jardim Tv Morena',
'mapa'=>'https://www.google.com/maps/search/?api=1&query=R.%20Spipe%20Calarge%2C%202-60%20-%20Jardim%20Tv%20Morena%2C%20Campo%20Grande%20-%20MS%2C%2079050-261&query_place_id=ChIJeU9uXqzohpQRca2MmOp0FZo',
'aviso'=>'',
'pausado'=>'0',
'pausa_msg'=>'Pedidos pausados no momento. Voltamos já.',
'maio_gratis'=>'2',
'maio_preco'=>'4',
'maio_max'=>'6',
'sug_bebida'=>'Refrigerante lata 350ml',
'horarios'=>'[null,{"ab":"18:00","fe":"00:00"},{"ab":"18:00","fe":"00:00"},{"ab":"18:00","fe":"00:00"},{"ab":"18:00","fe":"00:00"},{"ab":"18:00","fe":"00:30"},{"ab":"18:30","fe":"00:30"}]',
];
}
function menu_build(){
$d=db();
$cfg=cfg_padrao();
foreach($d->query('SELECT chave,valor FROM config') as $r)$cfg[$r['chave']]=$r['valor'];
$h=json_decode($cfg['horarios'],true);
if(!is_array($h)||count($h)!==7)$h=json_decode(cfg_padrao()['horarios'],true);
unset($cfg['horarios']);
$cfg['pausado']=(int)$cfg['pausado'];
$cfg['maio_gratis']=(int)$cfg['maio_gratis'];
$cfg['maio_max']=(int)$cfg['maio_max'];
$cfg['maio_preco']=(float)$cfg['maio_preco'];
return [
'cfg'=>$cfg,
'horarios'=>$h,
'cats'=>$d->query('SELECT slug,nome FROM categorias ORDER BY ordem,id')->fetchAll(),
'items'=>$d->query('SELECT i.id,c.slug cat,c.personaliza pers,i.nome,i.descricao,i.preco,i.codigo,i.foto,i.destaque,i.esgotado FROM itens i JOIN categorias c ON c.id=i.categoria_id WHERE i.ativo=1 ORDER BY c.ordem,c.id,i.ordem,i.id')->fetchAll(),
'extras'=>$d->query('SELECT nome,preco FROM extras WHERE esgotado=0 ORDER BY ordem,id')->fetchAll(),
];
}
function menu_gravar(){
$m=menu_build();
file_put_contents(__DIR__.'/menu.json',json_encode($m,JSON_UNESCAPED_UNICODE),LOCK_EX);
return $m;
}
function menu(){
$f=__DIR__.'/menu.json';
if(is_file($f)){
$j=json_decode(file_get_contents($f),true);
if(is_array($j)&&isset($j['cfg']))return $j;
}
return menu_gravar();
}
function hfmt($t){
[$a,$b]=explode(':',$t);
return (int)$a.'h'.($b!=='00'?$b:'');
}
function horas_txt($h){
$n=['domingo','segunda','terça','quarta','quinta','sexta','sábado'];
$g=[];
foreach([1,2,3,4,5,6,0] as $d){
$x=$h[$d]??null;
$k=$x&&!empty($x['ab'])?$x['ab'].'-'.$x['fe']:'f';
$u=count($g)-1;
if($u>=0&&$g[$u]['k']===$k)$g[$u]['d'][]=$d;else $g[]=['k'=>$k,'d'=>[$d],'x'=>$x];
}
$p=[];
foreach($g as $r){
$l=ucfirst($n[$r['d'][0]]);
if(count($r['d'])>1)$l.=' a '.$n[end($r['d'])];
$p[]=$r['k']==='f'?$l.' fechado':$l.' '.hfmt($r['x']['ab']).' às '.hfmt($r['x']['fe']);
}
return implode(' · ',$p);
}
