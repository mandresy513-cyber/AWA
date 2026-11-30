<?php
date_default_timezone_set('Indian/Antananarivo');session_start();
ini_set('display_errors','1');error_reporting(E_ALL);
register_shutdown_function(function(){$e=error_get_last();if($e&&in_array($e['type'],[1,4]))echo '<div style="background:#c0392b;color:#fff;padding:14px;border-radius:12px;font-family:monospace;font-size:13px;margin:16px"><b>Erreur PHP fatale :</b> '.htmlspecialchars($e['message']).' — ligne '.$e['line'].' de '.$e['file'].'</div>';});
$C=require __DIR__.'/config.php';
try{$db=new PDO("mysql:host={$C['host']};charset=utf8mb4",$C['user'],$C['pass']);$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
$db->exec("CREATE DATABASE IF NOT EXISTS `{$C['db']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");$db->exec("USE `{$C['db']}`");}
catch(Exception $e){die('Connexion MySQL impossible : démarrez MySQL dans XAMPP ou corrigez config.php');}
foreach(["users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120),email VARCHAR(160) UNIQUE,pass VARCHAR(255),role VARCHAR(10),sys VARCHAR(3),matricule VARCHAR(24) NULL,status VARCHAR(10) DEFAULT 'active')",
"unis(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(200),country VARCHAR(40),fees VARCHAR(60),tuition VARCHAR(60),fields TEXT,reqdocs TEXT)",
"apps(id INT AUTO_INCREMENT PRIMARY KEY,sys VARCHAR(3),user_id INT,agent_id INT NULL,origin VARCHAR(12),uni_id INT NULL,level VARCHAR(20),field VARCHAR(100),job_id INT NULL,step INT DEFAULT 1,t0 VARCHAR(19) NULL,created VARCHAR(19))",
"pays(id INT AUTO_INCREMENT PRIMARY KEY,app_id INT,kind VARCHAR(10),method VARCHAR(10),ref VARCHAR(100),file VARCHAR(60) NULL,amount VARCHAR(30),cur VARCHAR(4),status VARCHAR(12) DEFAULT 'pending',inv VARCHAR(30) NULL,vat VARCHAR(19) NULL,vby VARCHAR(120) NULL,created VARCHAR(19))",
"docs(id INT AUTO_INCREMENT PRIMARY KEY,app_id INT,name VARCHAR(200),file VARCHAR(60) NULL,status VARCHAR(10) DEFAULT 'none')",
"jobs(id INT AUTO_INCREMENT PRIMARY KEY,code VARCHAR(40),title VARCHAR(160),company VARCHAR(160),descr TEXT,salary VARCHAR(60),perks VARCHAR(200),permit VARCHAR(30))",
"logs(id INT AUTO_INCREMENT PRIMARY KEY,app_id INT,who VARCHAR(120),what VARCHAR(255),`at` VARCHAR(19))"] as $t)$db->exec("CREATE TABLE IF NOT EXISTS $t CHARACTER SET utf8mb4");
foreach(["matricule"=>"ALTER TABLE users ADD COLUMN matricule VARCHAR(24) NULL","status"=>"ALTER TABLE users ADD COLUMN status VARCHAR(10) DEFAULT 'active'","reqdocs"=>"ALTER TABLE unis ADD COLUMN reqdocs TEXT"] as $c=>$s){try{$db->exec($s);}catch(Exception $e){}}
function q($s,$a=[]){global $db;$r=$db->prepare($s);$r->execute($a);return $r;}
function all($s,$a=[]){return q($s,$a)->fetchAll();}
function one($s,$a=[]){return q($s,$a)->fetch();}
function h($s){return htmlspecialchars((string)$s);}
function now(){return date('Y-m-d H:i:s');}
function lg($id,$w){global $u;q("INSERT INTO logs(app_id,who,what,`at`)VALUES(?,?,?,?)",[$id,$u['name'],$w,now()]);}
function up($k){if(empty($_FILES[$k]['name']))return null;$x=strtolower(pathinfo($_FILES[$k]['name'],PATHINFO_EXTENSION));if(!in_array($x,['pdf','jpg','jpeg','png']))return null;$n=bin2hex(random_bytes(8)).".$x";move_uploaded_file($_FILES[$k]['tmp_name'],__DIR__."/uploads/$n");return $n;}
function fm($f,$l,$c=''){$o='<form method="post" class="in">';foreach($f as $k=>$v)$o.='<input type="hidden" name="'.$k.'" value="'.h($v).'">';return $o."<button class=\"$c\">".h($l).'</button></form>';}
function matricule($sy){$n=1+(int)one("SELECT COUNT(*) c FROM users WHERE role='agent' AND sys=?",[$sy])['c'];while(one("SELECT 1 FROM users WHERE matricule=?",[$m=sprintf('%s-AG-%04d',strtoupper($sy),$n)]))$n++;return $m;}
$p=password_hash('Admin@2026',PASSWORD_DEFAULT);$pa=password_hash('Agent@2026',PASSWORD_DEFAULT);
foreach([['Admin AUA','admin@aua.mg',$p,'admin','aua',null],['Admin AWA','admin@awa.mg',$p,'admin','awa',null],['Agent AUA','agent@aua.mg',$pa,'agent','aua','AUA-AG-0001'],['Agent AWA','agent@awa.mg',$pa,'agent','awa','AWA-AG-0001']] as $x)if(!one("SELECT 1 FROM users WHERE email=?",[$x[1]]))q("INSERT INTO users(name,email,pass,role,sys,matricule,status)VALUES(?,?,?,?,?,?,'active')",$x);
q("UPDATE users SET status='active' WHERE status IS NULL OR status=''");
if(!one("SELECT 1 FROM users"))q("INSERT INTO unis(name,country,fees,tuition,fields)VALUES('Université exemple (à remplacer)','Maurice','50 EUR','4000 EUR/an','Informatique,Gestion,Droit')");
$ST=['aua'=>[1=>'Candidature',2=>'Offer Letter',3=>'Paiement université',4=>'Catalogue logement',5=>'Paiement hébergement',6=>'Visa étudiant',7=>'Rappel logement (facultatif)',8=>'Départ'],'awa'=>[1=>'Candidature',2=>'Entretien',3=>'Acceptation & contrat',4=>'Dossier permis & expédition',5=>'Attente Work Permit']];
$DL=[2=>21,3=>7,6=>45];
$K=['cand'=>'Frais de candidature université (transfert)','agency'=>'Frais d’agence AUA (1re tranche)','univ'=>'Paiement université (transfert)','hous'=>'Paiement hébergement (transfert)','fee'=>'Frais de traitement (10 000 Ar)','ship'=>'Frais d’expédition'];
$KS=['aua'=>['cand','agency','univ','hous'],'awa'=>['fee','ship']];
function docsFor($l){$d=['Passeport (valable 3 ans)','Certificat de naissance','Diplôme de baccalauréat','Relevé de notes du bac certifié','Relevés de notes certifiés (3 dernières années)','CV en anglais','Lettre de motivation en anglais','Diplôme en anglais'];
 if($l=='Bachelor')$d[]='Diplôme ou attestation de brevet';if($l!='Bachelor')$d[]='Diplôme de Licence';if($l=='Doctorate / PhD')$d[]='Diplôme de Master';return $d;}
$COMMON=['Passeport (valable 3 ans)','Certificat de naissance','Diplôme de baccalauréat','Relevé de notes du bac certifié','Relevés de notes certifiés (3 dernières années)','CV en anglais','Lettre de motivation en anglais','Diplôme en anglais','Diplôme ou attestation de brevet','Diplôme de Licence','Diplôme de Master'];
$u=!empty($_SESSION['u'])?one("SELECT * FROM users WHERE id=?",[$_SESSION['u']]):null;
if($u&&empty($u['status']))$u['status']='active';
$pend=$u&&$u['role']=='agent'&&$u['status']!='active';
$staff=$u&&$u['role']!='client'&&!$pend;$adm=$u&&$u['role']=='admin';
if(isset($_GET['f'])&&$u){$f=basename($_GET['f']);$o=one("SELECT a.user_id,a.sys,a.agent_id FROM apps a JOIN (SELECT app_id,file FROM docs UNION SELECT app_id,file FROM pays) x ON x.app_id=a.id WHERE x.file=?",[$f]);
 if($o&&($o['user_id']==$u['id']||($staff&&$o['sys']==$u['sys']&&($adm||$o['agent_id']==$u['id'])))){$t=['pdf'=>'application/pdf','png'=>'image/png','jpg'=>'image/jpeg','jpeg'=>'image/jpeg'][pathinfo($f,PATHINFO_EXTENSION)]??'application/octet-stream';header("Content-Type: $t");readfile(__DIR__."/uploads/$f");}else http_response_code(403);exit;}
if($_SERVER['REQUEST_METHOD']=='POST'){$a=$_POST['a']??'';$id=(int)($_POST['id']??0);
 if($a=='login'){$r=one("SELECT * FROM users WHERE email=?",[trim($_POST['email'])]);if($r&&password_verify($_POST['pass'],$r['pass']))$_SESSION['u']=$r['id'];else $_SESSION['m']='Identifiants incorrects.';}
 elseif($a=='register'){$isag=($_POST['role']??'')=='agent';$sy=$_POST['sys']=='awa'?'awa':'aua';try{if($isag){$m=matricule($sy);q("INSERT INTO users(name,email,pass,role,sys,matricule,status)VALUES(?,?,?,'agent',?,?,'pending')",[$_POST['name'],trim($_POST['email']),password_hash($_POST['pass'],PASSWORD_DEFAULT),$sy,$m]);$_SESSION['m']="Compte agent créé. Votre matricule : $m — en attente d'acceptation par l'administrateur.";}else{q("INSERT INTO users(name,email,pass,role,sys)VALUES(?,?,?,'client',?)",[$_POST['name'],trim($_POST['email']),password_hash($_POST['pass'],PASSWORD_DEFAULT),$sy]);$_SESSION['m']='Compte créé, connectez-vous.';}}catch(Exception $e){$_SESSION['m']='Email déjà utilisé.';}}
 elseif($a=='logout'){session_destroy();session_start();}
 elseif($a=='pwd'&&$u){$r=one("SELECT pass FROM users WHERE id=?",[$u['id']]);
  if(!password_verify($_POST['old']??'',$r['pass']))$_SESSION['m']='Mot de passe actuel incorrect.';
  elseif(strlen($_POST['new']??'')<6)$_SESSION['m']='Nouveau mot de passe trop court (6 caractères minimum).';
  else{q("UPDATE users SET pass=? WHERE id=?",[password_hash($_POST['new'],PASSWORD_DEFAULT),$u['id']]);$_SESSION['m']='Mot de passe changé avec succès.';}}
 elseif($u){$ap=$id?one("SELECT * FROM apps WHERE id=?",[$id]):null;
  $can=$ap&&($ap['user_id']==$u['id']||($staff&&$ap['sys']==$u['sys']&&($adm||$ap['agent_id']==$u['id'])));
  if($a=='newapp'){
   if(empty($_POST['ok']))$_SESSION['m']='Vous devez accepter le contrat de prestation.';
   else{$cid=$u['id'];$org='autonome';$ag=null;
    if($staff){$e=trim($_POST['cemail']);$ex=one("SELECT id FROM users WHERE email=?",[$e]);if($ex)$cid=$ex['id'];else{$pw=bin2hex(random_bytes(3));q("INSERT INTO users(name,email,pass,role,sys)VALUES(?,?,?,'client',?)",[$_POST['cname'],$e,password_hash($pw,PASSWORD_DEFAULT),$u['sys']]);$cid=$db->lastInsertId();$_SESSION['m']="Compte étudiant créé : $e / mot de passe : $pw";}$org='bureau';$ag=$u['id'];}
    q("INSERT INTO apps(sys,user_id,agent_id,origin,uni_id,level,field,job_id,created)VALUES(?,?,?,?,?,?,?,?,?)",[$u['sys'],$cid,$ag,$org,($_POST['uni']??null)?:null,$_POST['level']??null,$_POST['field']??null,($_POST['job']??null)?:null,now()]);$n=$db->lastInsertId();
    if($u['sys']=='aua'){$ud=($_POST['uni']??'')?one("SELECT reqdocs FROM unis WHERE id=?",[(int)$_POST['uni']]):null;$ds=($ud&&trim((string)$ud['reqdocs']))?array_values(array_filter(array_map('trim',preg_split("/[\n,]+/",trim($ud['reqdocs']))))):docsFor($_POST['level']);foreach($ds as $d)q("INSERT INTO docs(app_id,name)VALUES(?,?)",[$n,$d]);}lg($n,"Dossier créé ($org), contrat accepté");}}
  elseif($a=='doc'&&$can){if($f=up('file')){if(!empty($_POST['did']))q("UPDATE docs SET file=?,status='pending' WHERE id=? AND app_id=?",[$f,$_POST['did'],$id]);else q("INSERT INTO docs(app_id,name,file,status)VALUES(?,?,?,?)",[$id,$_POST['name'],$f,$staff?'ok':'pending']);lg($id,'Document téléversé');}}
  elseif($a=='docst'&&$can&&$staff){q("UPDATE docs SET status=? WHERE id=? AND app_id=?",[$_POST['r'],$_POST['did'],$id]);lg($id,'Document '.($_POST['r']=='ok'?'validé':'à remplacer'));}
  elseif($a=='pay'&&$can){if($_POST['kind']=='agency'&&$_POST['method']=='swift')$_SESSION['m']='Aucun virement bancaire pour les frais d’agence.';else{q("INSERT INTO pays(app_id,kind,method,ref,file,amount,cur,created)VALUES(?,?,?,?,?,?,?,?)",[$id,$_POST['kind'],$_POST['method'],$_POST['ref'],up('file'),$_POST['amount'],$_POST['cur'],now()]);lg($id,'Paiement soumis : '.$_POST['kind']);}}
  elseif($a=='payv'&&$staff){$p=one("SELECT p.*,a.sys FROM pays p JOIN apps a ON a.id=p.app_id WHERE p.id=?",[$_POST['pid']]);
   if($p&&$p['sys']==$u['sys']&&($adm||$p['sys']=='awa')){if($_POST['r']=='ok'){$n=one("SELECT COUNT(*) c FROM pays WHERE inv IS NOT NULL")['c']+1;$inv=sprintf('FAC-%s-%s-%04d',$p['kind']=='agency'?'AG':'TR',date('Y'),$n);
     q("UPDATE pays SET status='validated',inv=?,vat=?,vby=? WHERE id=?",[$inv,now(),$u['name'],$p['id']]);if(in_array($p['kind'],['cand','univ','hous']))q("UPDATE apps SET t0=? WHERE id=?",[now(),$p['app_id']]);lg($p['app_id'],"Paiement validé ($inv)");}
    else{q("UPDATE pays SET status='rejected' WHERE id=?",[$p['id']]);lg($p['app_id'],'Paiement refusé');}}}
  elseif($a=='next'&&$can&&$staff){$s=$ap['step'];$ok=true;$has=fn($k)=>one("SELECT 1 FROM pays WHERE app_id=? AND kind=? AND status='validated'",[$id,$k]);
   if($ap['sys']=='aua'){if($s==1&&(!$adm||one("SELECT 1 FROM docs WHERE app_id=? AND status!='ok'",[$id])||!$has('agency')))$ok=false;if($s==2&&!one("SELECT 1 FROM docs WHERE app_id=? AND name='Offer Letter'",[$id]))$ok=false;if($s==3&&!$has('univ'))$ok=false;if($s==5&&!$has('hous'))$ok=false;}
   else{if($s==1&&!$has('fee'))$ok=false;if($s==4&&!$has('ship'))$ok=false;}
   if($ok&&$s<count($GLOBALS['ST'][$ap['sys']])){q("UPDATE apps SET step=step+1 WHERE id=?",[$id]);if(!in_array($s+1,[2,6]))q("UPDATE apps SET t0=NULL WHERE id=?",[$id]);lg($id,'Étape validée : '.$GLOBALS['ST'][$ap['sys']][$s]);}else $_SESSION['m']='Conditions non réunies pour valider cette étape (documents, paiement validé, ou droits admin).';}
  elseif($a=='house'&&$can)lg($id,'Choix hébergement : '.$_POST['c']);
  elseif($a=='setuni'&&$can&&$staff&&$ap['sys']=='aua'){$nid=($_POST['uni']??'')?:null;$nn=$nid?one("SELECT name FROM unis WHERE id=?",[$nid])['name']:'';q("UPDATE apps SET uni_id=? WHERE id=?",[$nid,$id]);lg($id,'Université confirmée : '.$nn);$_SESSION['m']='Université enregistrée pour ce candidat : '.$nn;}
  elseif($a=='relance'&&$can)lg($id,'Relance du candidat : paiement non encore validé');
  elseif($a=='recand'&&$can){q("UPDATE apps SET step=1,t0=NULL,created=? WHERE id=?",[now(),$id]);lg($id,"Recandidature : nouveau dossier, retour à l'étape 1 (Candidature)");$_SESSION['m']='Recandidature enregistrée : le dossier repart à l\'étape 1 (Candidature).';}
  elseif($a=='uni'&&$adm)q("INSERT INTO unis(name,country,fees,tuition,fields,reqdocs)VALUES(?,?,?,?,?,?)",[$_POST['name'],$_POST['country'],$_POST['fees'],$_POST['tuition'],$_POST['fields'],($_POST['reqdocs']??'')]);
  elseif($a=='unireq'&&$adm){$ds=array_values(array_filter(array_map('trim',array_merge((array)($_POST['req']??[]),[trim($_POST['newdoc']??'')]))));q("UPDATE unis SET reqdocs=? WHERE id=?",[$id?implode("\n",$ds):'',$id]);$_SESSION['m']='Dossiers à fournir mis à jour pour le partenaire.';}
  elseif($a=='agent'&&$adm){try{q("INSERT INTO users(name,email,pass,role,sys,matricule,status)VALUES(?,?,?,'agent',?,?,?)",[$_POST['name'],$_POST['email'],password_hash($_POST['pass'],PASSWORD_DEFAULT),$u['sys'],matricule($u['sys']),$_POST['status']=='pending'?'pending':'active']);$_SESSION['m']='Agent créé.';}catch(Exception $e){$_SESSION['m']='Email déjà utilisé.';}}
  elseif($a=='agentok'&&$adm){$t=one("SELECT * FROM users WHERE id=? AND role='agent' AND sys=? AND status='pending'",[$id,$u['sys']]);if($t){q("UPDATE users SET status='active' WHERE id=?",[$id]);$_SESSION['m']='Agent '.$t['matricule'].' accepté.';}}
  elseif($a=='agentko'&&$adm){$t=one("SELECT * FROM users WHERE id=? AND role='agent' AND sys=? AND status='pending'",[$id,$u['sys']]);if($t){q("DELETE FROM users WHERE id=?",[$id]);$_SESSION['m']='Agent '.$t['matricule'].' refusé et supprimé.';}}
  elseif($a=='job'&&$adm)q("INSERT INTO jobs(code,title,company,descr,salary,perks,permit)VALUES(?,?,?,?,?,?,?)",[$_POST['code'],$_POST['title'],$_POST['company'],$_POST['descr'],$_POST['salary'],$_POST['perks'],$_POST['permit']]);}
 header('Location: ./');exit;}
$M=$_SESSION['m']??'';unset($_SESSION['m']);
function card($a){global $ST,$DL,$K,$KS,$u,$staff,$adm;$s=$a['sys'];$i=$a['id'];$cl=one("SELECT name,email FROM users WHERE id=?",[$a['user_id']]);
 $D=all("SELECT * FROM docs WHERE app_id=?",[$i]);$P=all("SELECT * FROM pays WHERE app_id=? ORDER BY id",[$i]);$L=all("SELECT * FROM logs WHERE app_id=? ORDER BY id DESC LIMIT 6",[$i]);
 $c=$s=='aua'?one("SELECT name n FROM unis WHERE id=?",[$a['uni_id']]):one("SELECT CONCAT(title,' — ',company) n FROM jobs WHERE id=?",[$a['job_id']]);
 $dl=$s=='aua'?($DL[$a['step']]??0):0;$al='';if($dl&&$a['t0']){$x=(int)floor((time()-strtotime($a['t0']))/86400)-$dl;if($a['step']==6?$adm:($staff||$a['step']==3))$al=$x>0?"<b class=late>J+$x</b>":'<span class=b>'.(-$x).' j restants</span>';}
 echo "<div class=card><h3>#$i · ".h($cl['name'])." <small>".h($cl['email'])." · ".h($a['origin']??'')."</small></h3><p>".h($c['n']??'')." ".h($a['level'])." ".h($a['field'])." $al</p><ul class=steps>";
 foreach($ST[$s] as $n=>$t)echo '<li class="'.($n<$a['step']?'ok':($n==$a['step']?'cur':'')).'">'.$n.'. '.h($t).'</li>';echo '</ul>';
 if($staff&&$s=='aua'){echo '<form method=post class=in><input type=hidden name=a value=setuni><input type=hidden name=id value='.$i.'><select name=uni><option value="">— Choisir l’université —</option>';foreach(all("SELECT id,name FROM unis ORDER BY name") as $x)echo '<option value="'.$x['id'].'"'.((int)$a['uni_id']==(int)$x['id']?' selected':'').'>'.h($x['name']).'</option>';echo '</select><button class=g>Confirmer l’université</button></form><br>';}
 if($a['step']==1&&$s=='aua')echo '<div class=note>L’étape Candidature n’est terminée qu’une fois les paiements vérifiés et validés par un administrateur.</div>';
 echo '<table><tr><th>Document<th>Statut<th>Fichier<th></tr>';
 foreach($D as $d){echo '<tr><td>'.h($d['name']).'<td><span class="b '.$d['status'].'">'.$d['status'].'</span><td>'.($d['file']?'<a target=_blank href="?f='.$d['file'].'">voir</a>':'');echo '<td>';
  if($d['status']!='ok')echo '<div class=addzone><form method=post enctype=multipart/form-data class=in><input type=hidden name=a value=doc><input type=hidden name=id value='.$i.'><input type=hidden name=did value='.$d['id'].'><input type=file name=file required><button class=g>Envoyer</button></form></div> ';
  if($staff&&$d['file']){echo fm(['a'=>'docst','id'=>$i,'did'=>$d['id'],'r'=>'ok'],'Valider').fm(['a'=>'docst','id'=>$i,'did'=>$d['id'],'r'=>'ko'],'À remplacer','r');}echo '</tr>';}
 $nm=$a['step']==2&&$staff?'Offer Letter':($a['step']==8?'Billet d’avion':'');
 echo '</table><div class=addzone><form method=post enctype=multipart/form-data class=in><input type=hidden name=a value=doc><input type=hidden name=id value='.$i.'><input name=name value="'.h($nm).'" placeholder="Nom du document" required><input type=file name=file required><button class=g>Ajouter un document</button></form></div>';
 echo '<h4>Paiements</h4><table><tr><th>Type<th>Mode<th>Montant<th>REF<th>Statut<th>Facture<th></tr>';
 foreach($P as $p){echo '<tr><td>'.h($K[$p['kind']]).'<td>'.$p['method'].'<td>'.h($p['amount'].' '.$p['cur']).'<td>'.h($p['ref']).($p['file']?' <a target=_blank href="?f='.$p['file'].'">justificatif</a>':'').'<td><span class="b '.$p['status'].'">'.$p['status'].'</span><td>'.h($p['inv']).($p['vat']?'<br><small>validé '.$p['vat'].' par '.h($p['vby']).'</small>':'').'<td>';
  if($p['status']=='pending'&&$staff&&($adm||$s=='awa'))echo fm(['a'=>'payv','pid'=>$p['id'],'r'=>'ok'],'Valider').fm(['a'=>'payv','pid'=>$p['id'],'r'=>'ko'],'Refuser','r');echo '</tr>';}
 echo '</table><div class=addzone><form method=post enctype=multipart/form-data class=in><input type=hidden name=a value=pay><input type=hidden name=id value='.$i.'><select name=kind>';foreach($KS[$s] as $k)echo "<option value=$k>".h($K[$k]).'</option>';
 echo '</select><select name=method><option value=mvola>MVOLA (REF)<option value=cash>Cash au bureau<option value=swift>Virement (SWIFT)</select><input name=amount placeholder="Montant" size=10 required><select name=cur><option>MGA<option>EUR<option>USD<option>MUR</select><input name=ref placeholder="REF MVOLA"><input type=file name=file><button class=g>Soumettre le paiement</button></form></div><br>';
 if($s=='aua'&&in_array($a['step'],[4,7]))echo '<div class=addzone><form method=post class=in><input type=hidden name=a value=house><input type=hidden name=id value='.$i.'><select name=c><option>Catalogue AUA<option>Hébergeur légal externe<option>Hébergement personnel</select><button class=g>Choisir l’hébergement</button></form></div> <small>L’agence AUA décline toute responsabilité si la réservation n’est pas finalisée 3 jours avant le départ.</small>';
 if(!$staff&&$a['step']==1&&one("SELECT 1 FROM pays WHERE app_id=? AND status='pending' AND created<?",[$i,date('Y-m-d H:i:s',time()-604800)]))echo fm(['a'=>'relance','id'=>$i],'Relancer l’agence');
 if($staff&&$a['step']<count($ST[$s])&&($a['step']>1||$adm||$s=='awa'))echo fm(['a'=>'next','id'=>$i],'Valider l’étape et passer à la suivante','g');
 if($a['user_id']==$u['id']||$staff)echo fm(['a'=>'recand','id'=>$i],'Recandidater — recommencer à l’étape 1 (Candidature)','r');
 echo '<details><summary>Historique</summary>';foreach($L as $l)echo '<small>'.$l['at'].' · '.h($l['who']).' · '.h($l['what']).'</small><br>';echo '</details></div>';}
?><!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>AUA · Abroad Universiti Agency</title><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700&display=swap" rel="stylesheet"><link rel="icon" type="image/webp" href="data:image/webp;base64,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"><style>
:root{--o:#F28D35;--g:#00334E;--bg:#e9edf2;--sh-d:#c4cbd6;--sh-l:#ffffff}
*{box-sizing:border-box}
body{margin:0;font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--g)}
a{color:var(--g)}
header{background:var(--bg);box-shadow:6px 6px 14px var(--sh-d),-6px -6px 14px var(--sh-l);padding:12px 20px;display:flex;gap:14px;align-items:center;flex-wrap:wrap;position:sticky;top:0;z-index:5;border-radius:0 0 18px 18px}
header img{height:46px;filter:drop-shadow(2px 2px 3px rgba(0,51,78,.25))}
header span{margin-left:auto;font-weight:700;color:var(--g)}
main{max-width:1050px;margin:auto;padding:24px 20px}
.card,details,.box{background:var(--bg);border:none;border-radius:18px;padding:18px;margin-bottom:16px;box-shadow:9px 9px 20px var(--sh-d),-9px -9px 20px var(--sh-l)}
summary{cursor:pointer;font-weight:700;color:var(--g)}
h2,h3,h4{margin:.2em 0 .6em;color:var(--g)}
button{background:var(--bg);color:var(--g);border:none;border-radius:12px;padding:9px 16px;font:inherit;font-weight:700;cursor:pointer;box-shadow:5px 5px 12px var(--sh-d),-5px -5px 12px var(--sh-l);transition:box-shadow .15s,transform .15s}
button:hover{transform:translateY(-1px)}
button:active{box-shadow:inset 4px 4px 9px var(--sh-d),inset -4px -4px 9px var(--sh-l);transform:none}
button:focus{outline:2px solid rgba(242,141,53,.5);outline-offset:2px}
button.g{color:#fff;background:linear-gradient(145deg,#0a4a6e,#00283c)}
button.g:active{box-shadow:inset 4px 4px 9px rgba(0,0,0,.45),inset -4px -4px 9px rgba(255,255,255,.08)}
button.r{color:#b33333;background:var(--bg)}
button.r:active{box-shadow:inset 4px 4px 9px #d8cccb,inset -4px -4px 9px var(--sh-l)}
input,select,textarea{font:inherit;padding:9px 12px;border:none;border-radius:10px;margin:3px 0;max-width:100%;background:var(--bg);color:var(--g);box-shadow:inset 4px 4px 8px var(--sh-d),inset -4px -4px 8px var(--sh-l)}
input:focus,select:focus,textarea:focus{outline:2px solid rgba(242,141,53,.5)}
form.in{display:inline-flex;flex-wrap:wrap;gap:6px;align-items:center}
.addzone{display:none}body.showadd .addzone{display:block;margin-top:6px}
button.addbtn{padding:8px 16px;font-size:14px;color:#fff;background:linear-gradient(145deg,#0a4a6e,#00283c);margin:8px 0}
table{width:100%;border-collapse:collapse;font-size:14px}
td,th{padding:7px 6px;border-bottom:1px solid #d5dce5;text-align:left;color:var(--g)}
th{color:#0a4a6e}
.steps{display:flex;gap:8px;flex-wrap:wrap;list-style:none;padding:0}
.steps li{padding:6px 12px;border-radius:99px;background:var(--bg);box-shadow:4px 4px 8px var(--sh-d),-4px -4px 8px var(--sh-l);font-size:13px;color:var(--g)}
.steps .ok{background:linear-gradient(145deg,#0a4a6e,#00283c);color:#fff}
.steps .cur{background:linear-gradient(145deg,#f59b4e,#e07c22);color:#fff;font-weight:700}
.note{background:var(--bg);border-left:4px solid var(--o);padding:10px 14px;border-radius:12px;margin-bottom:14px;box-shadow:5px 5px 12px var(--sh-d),-5px -5px 12px var(--sh-l);color:var(--g)}
.late{color:#fff;background:#c0392b;padding:2px 8px;border-radius:8px}
.b{padding:3px 10px;border-radius:99px;font-size:12px;font-weight:700;background:var(--bg);box-shadow:3px 3px 6px var(--sh-d),-3px -3px 6px var(--sh-l)}
.b.ok,.b.validated{color:#0a4a6e;background:#cfe3ef}
.b.ko,.b.rejected{color:#8f2222;background:#f5c6c6}
.b.pending{color:#9a5b12;background:#fbe3c8}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px}
small{color:#48627a}
textarea{width:100%}
::selection{background:rgba(242,141,53,.4)}
.filebtn svg{width:16px;height:16px;flex:none}
.voirbtn{padding:6px 14px;font-size:13px;color:#fff;background:linear-gradient(145deg,#0a4a6e,#00283c);box-shadow:3px 3px 7px var(--sh-d),-3px -3px 7px var(--sh-l)}
.candrow>td,.agrow>td{background:rgba(255,255,255,.55);border-radius:12px}
.agcand{margin-top:8px}.agcount{font-size:13px;color:#48627a;margin-left:6px}
.agper.on{box-shadow:inset 3px 3px 7px var(--sh-d),inset -3px -3px 7px var(--sh-l);color:var(--o)}
.hamb{display:inline-flex;align-items:center;padding:8px 10px}
.hmenu{display:none;position:absolute;right:12px;top:66px;background:var(--bg);border-radius:14px;box-shadow:9px 9px 20px var(--sh-d),-9px -9px 20px var(--sh-l);padding:14px;z-index:60;min-width:300px}
.hmenu.open{display:block}.hmenu form{margin:4px 0}.hmenu input{width:100%}
.hmenu hr{border:none;border-top:1px solid #d5dce5;margin:10px 0}



input[type=file].filehide{position:absolute;width:1px;height:1px;opacity:0;overflow:hidden;clip:rect(0 0 0 0)}
.filebtn{display:inline-flex;align-items:center;gap:6px;background:var(--bg);color:var(--g);border:none;border-radius:12px;padding:9px 14px;font:inherit;font-weight:700;cursor:pointer;box-shadow:5px 5px 12px var(--sh-d),-5px -5px 12px var(--sh-l);user-select:none;max-width:100%}
.filebtn:active{box-shadow:inset 4px 4px 9px var(--sh-d),inset -4px -4px 9px var(--sh-l)}
.filebtn.has{color:#0a4a6e;background:#cfe3ef;box-shadow:inset 3px 3px 7px var(--sh-d),inset -3px -3px 7px var(--sh-l)}


</style></head><body>
<header><img src="data:image/webp;base64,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" alt="AUA"><span style="font-size:12px;opacity:.55;font-weight:700">v14</span><?php if($u):?><span><?=h($u['name'])?> · espace <?=strtoupper($u['sys'])?> · <?=['admin'=>'Administrateur','agent'=>'Agent','client'=>$u['sys']=='aua'?'Étudiant':'Candidat'][$u['role']]?><?=($u['role']=='agent'&&$u['matricule'])?' · Matricule '.h($u['matricule']):''?></span><button type=button class=hamb id=hambbtn aria-label="Menu"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button><div class=hmenu id=hmenu><form method=post><input type=hidden name=a value=pwd><input type=password name=old placeholder="Mot de passe actuel" required><br><input type=password name=new placeholder="Nouveau mot de passe (6+ caractères)" required minlength=6><br><button class=g>Changer le mot de passe</button></form><hr><?=fm(['a'=>'logout'],'Déconnexion','g')?></div><?php endif?></header><main>
<?php if($M)echo '<div class=note>'.h($M).'</div>';
if(!$u):?><div class=grid><form method=post class=box><h2>Connexion</h2><input type=hidden name=a value=login><input name=email type=email placeholder=Email required><br><input name=pass type=password placeholder="Mot de passe" required><br><button>Se connecter</button></form>
<form method=post class=box><h2>Créer un compte</h2><input type=hidden name=a value=register><input name=name placeholder="Nom complet" required><br><input name=email type=email placeholder=Email required><br><input name=pass type=password placeholder="Mot de passe" required><br><select name=sys><option value=aua>AUA — Étudiant (études à l’étranger)<option value=awa>AWA — Candidat (emploi à l’étranger)</select><br><select name=role><option value=client>Étudiant / Candidat<option value=agent>Agent (acceptation par un admin requise)</select><br><button>S’inscrire</button></form></div>
<?php else:$sy=$u['sys'];if($pend)echo '<div class=box><h2>Compte agent en attente d’acceptation</h2><p>Votre matricule : <b>'.h($u['matricule']??'—').'</b></p><p>Votre compte doit être accepté par un administrateur de l’espace '.strtoupper($sy).' avant de pouvoir créer des dossiers et des comptes.</p></div>';else{
 $unis=all("SELECT * FROM unis");$jobs=all("SELECT * FROM jobs");
 $apps=all("SELECT * FROM apps WHERE ".($u['role']=='client'?"user_id=?":($adm?"sys=?":"agent_id=?"))." ORDER BY id DESC",[$u['role']=='client'?$u['id']:($adm?$sy:$u['id'])]);
 if($adm):$pp=one("SELECT COUNT(*) c FROM pays p JOIN apps a ON a.id=p.app_id WHERE p.status='pending' AND a.sys=?",[$sy])['c'];echo "<div class=box><b>".count($apps)." dossiers</b> · <b>$pp paiements à vérifier</b></div>";?>
 <?php $unm=[];foreach($unis as $x)$unm[$x['id']]=$x['name'];$jnm=[];foreach($jobs as $x)$jnm[$x['id']]=$x['title'].' — '.$x['company'];echo '<details><summary><b>Liste des candidats</b> ('.count($apps).')</summary><button type=button class=addbtn>Ajouter les dossiers</button><br><table><tr><th>#<th>Candidat<th>Email<th>Partenaire<th>Parcours<th>Étape actuelle<th></tr>';
 foreach($apps as $a){$cl2=one("SELECT name,email FROM users WHERE id=?",[$a['user_id']]);$pt=$a['sys']=='aua'?h($unm[$a['uni_id']]??'—'):h($jnm[$a['job_id']]??'—');
  $ld=[];foreach(all("SELECT what,`at` FROM logs WHERE app_id=? AND what LIKE 'Étape validée : %' ORDER BY id",[$a['id']]) as $l){$k=$l['what'];$ld[trim(substr($k,strpos($k,':')+1))]=$l['at'];}
  echo '<tr><td>#'.$a['id'].'<td><b>'.h($cl2['name']).'</b><td>'.h($cl2['email']).'<td>'.$pt.'<td><ul class=steps>';
  foreach($ST[$a['sys']] as $n=>$t)echo '<li class="'.($n<$a['step']?'ok':($n==$a['step']?'cur':'')).'" title="'.h($t.(isset($ld[$t])?' — le '.$ld[$t]:'')).'">'.$n.'</li>';
  echo '</ul><td><b>'.$a['step'].'/'.count($ST[$a['sys']]).'</b> '.h($ST[$a['sys']][$a['step']]??'').'<td><button type=button class=voirbtn data-c="c'.$a['id'].'">Voir ▾</button></tr>';
  echo '<tr class="candrow" id="c'.$a['id'].'" style="display:none"><td colspan=7><table class=ptab><tr><th>N°<th>Étape<th>Statut<th>Date</tr>';
  foreach($ST[$a['sys']] as $n=>$t){$st=$n<$a['step']?'Terminée':($n==$a['step']?'En cours':'À venir');
   $d=$ld[$t]??($n==1?$a['created']:'—');
   echo '<tr><td>'.$n.'<td>'.h($t).'<td><span class="b '.($n<$a['step']?'ok':($n==$a['step']?'pending':'')).'">'.$st.'</span><td>'.h($d).'</tr>';}
  echo '</table><h4>Dossier du candidat</h4>';
  card($a);
  echo '</td></tr>';}
 echo '</table><small>Survolez le numéro d\'une étape pour voir son nom. Cliquez sur « Voir » pour le détail du parcours et le dossier complet.</small></details>';?>
 <details><summary><b>Ajouter un agent</b></summary><form method=post><input type=hidden name=a value=agent><input name=name placeholder=Nom required><input name=email type=email placeholder=Email required><input name=pass placeholder="Mot de passe" required><select name=status><option value=active>Actif directement<option value=pending>En attente d’acceptation</select><button>Créer</button></form></details>
 <?php $pag=all("SELECT * FROM users WHERE role='agent' AND sys=? AND status='pending' ORDER BY id",[$sy]);$ags=all("SELECT * FROM users WHERE role='agent' AND sys=? ORDER BY id",[$sy]);
 if($pag){echo '<div class=box><b>Agents en attente d’acceptation</b><table><tr><th>Matricule<th>Nom<th>Email<th></tr>';foreach($pag as $g)echo '<tr><td><b>'.h($g['matricule']).'</b><td>'.h($g['name']).'<td>'.h($g['email']).'<td>'.fm(['a'=>'agentok','id'=>$g['id']],'Accepter','g').' '.fm(['a'=>'agentko','id'=>$g['id']],'Refuser','r').'</tr>';echo '</table></div>';}
 echo '<details><summary><b>Agents</b> ('.count($ags).')</summary><table><tr><th>Matricule<th>Nom<th>Email<th>Statut<th></tr>';foreach($ags as $g){echo '<tr><td>'.h($g['matricule']).'<td>'.h($g['name']).'<td>'.h($g['email']).'<td><span class="b '.($g['status']=='active'?'ok':'pending').'">'.($g['status']=='active'?'actif':'en attente').'</span><td><button type=button class=voirbtn data-c="g'.$g['id'].'">Suivi ▾</button></tr>'
 .'<tr class="agrow" id="g'.$g['id'].'" style="display:none"><td colspan=5><div class=agwrap>'
 .'<button type=button class="voirbtn agper on" data-p="week">Cette semaine</button> <button type=button class="agper" data-p="pweek">Semaine précédente</button> <button type=button class="agper" data-p="month">Mois</button> <button type=button class="agper" data-p="year">Année</button> <button type=button class=agcandbtn>Voir les candidats ajoutés ▾</button>'
 .'<table class=ptab><tr><th>N°<th>Action<th>Date</tr>';
  $n=0;foreach(all("SELECT * FROM logs WHERE who=? ORDER BY id DESC LIMIT 500",[$g['name']]) as $l){$n++;echo '<tr class="agact" data-t="'.$l['at'].'"><td>'.$n.'<td>'.h($l['what']).'<td>'.$l['at'].'</tr>';}
  if(!$n)echo '<tr><td>—<td><small>Aucune action enregistrée</small><td>—</tr>';
  echo '</table><span class=agcount></span><div class=agcand style="display:none"><h4>Candidats ajoutés par l\'agent</h4><table><tr><th>#<th>Candidat<th>Partenaire<th>Étape actuelle<th>Date d\'ajout</tr>';
  $nc=0;foreach(all("SELECT a.*,u.name un FROM apps a JOIN users u ON u.id=a.user_id WHERE a.agent_id=? ORDER BY a.id DESC",[$g['id']]) as $aa){$nc++;$pn=$aa['sys']=='aua'?one('SELECT name n FROM unis WHERE id=?',[$aa['uni_id']]):one('SELECT title n FROM jobs WHERE id=?',[$aa['job_id']]);echo '<tr><td>#'.$aa['id'].'<td>'.h($aa['un']).'<td>'.h($pn['n']??'—').'<td>'.$aa['step'].'/'.count($ST[$aa['sys']]).' '.h($ST[$aa['sys']][$aa['step']]??'').'<td>'.$aa['created'].'</tr>';}
  if(!$nc)echo '<tr><td colspan=5><small>Aucun candidat ajouté par cet agent.</small></tr>';
  echo '</table></div></div></td></tr>';}echo '</table></details>';?>
 <?php if($sy=='aua'):?><details open><summary><b>Ajouter un partenaire — Université</b></summary><form method=post><input type=hidden name=a value=uni><input name=name placeholder="Nom officiel" required><select name=country><option>Maurice<option>Dubaï<option>Malaisie<option>Singapour</select><input name=fees placeholder="Frais de candidature"><input name=tuition placeholder="Frais de scolarité"><input name=fields placeholder="Filières séparées par des virgules" size=40 required><textarea name=reqdocs placeholder="Dossiers à fournir (un par ligne ou séparés par des virgules) — sinon liste standard selon le niveau"></textarea><button>Ajouter</button></form>
 <h4>Liste des partenaires (<?=count($unis)?>)</h4><table><tr><th>#<th>Université<th>Pays<th>Frais de candidature<th>Scolarité<th>Filières<th>Dossiers à fournir<th></tr>
 <?php foreach($unis as $un){$cur=array_values(array_filter(array_map('trim',preg_split("/[\n,]+/",(string)($un['reqdocs']??'')))));echo '<tr><td>'.$un['id'].'<td><b>'.h($un['name']).'</b><td>'.h($un['country']).'<td>'.h($un['fees']).'<td>'.h($un['tuition']).'<td>'.h($un['fields']).'<td>'.($cur?h(implode(', ',$cur)):'<small>Liste standard (selon le niveau)</small>').'<td><details><summary>Choisir les dossiers</summary><form method=post><input type=hidden name=a value=unireq><input type=hidden name=id value='.$un['id'].'>';
 foreach($COMMON as $cd)echo '<label class=ck><input type=checkbox name=req[] value="'.h($cd).'"'.(in_array($cd,$cur)?' checked':'').'> '.h($cd).'</label><br>';
 echo '<input name=newdoc placeholder="Ajouter un nouveau document utile" size=28><button class=g>Enregistrer</button></form></details></tr>';}
 if(!$unis)echo '<tr><td colspan=8><small>Aucun partenaire pour le moment.</small></tr>';?></table></details>
 <?php else:?><details open><summary><b>Ajouter un partenaire — Entreprise / Offre</b></summary><form method=post><input type=hidden name=a value=job><input name=code placeholder=Code required><input name=title placeholder=Poste required><input name=company placeholder=Entreprise required><input name=salary placeholder=Salaire><input name=perks placeholder="Hébergement / repas / billet"><select name=permit><option>Work Permit<option>Occupation Permit</select><textarea name=descr placeholder="Description, profil, documents exigés, nombre de postes, date limite"></textarea><button>Publier</button></form>
 <h4>Liste des partenaires (<?=count($jobs)?>)</h4><table><tr><th>Code<th>Poste<th>Entreprise<th>Salaire<th>Permis<th></tr>
 <?php foreach($jobs as $j)echo '<tr><td>'.h($j['code']).'<td><b>'.h($j['title']).'</b><td>'.h($j['company']).'<td>'.h($j['salary']).'<td>'.h($j['permit']).'</tr>';
 if(!$jobs)echo '<tr><td colspan=6><small>Aucun partenaire pour le moment.</small></tr>';?></table></details><?php endif;endif;?>
 <details open><summary><b>Ajouter un candidat (nouvelle candidature)</b></summary><form method=post><input type=hidden name=a value=newapp>
 <?php if($staff):?><input name=cname placeholder="Nom de l’étudiant" required><input name=cemail type=email placeholder="Email de l’étudiant" required><br><?php endif;
 if($sy=='aua'):?><select id=dest><option>Maurice<option>Dubaï<option>Malaisie<option>Singapour</select><select name=uni id=uni></select><select name=level><option>Bachelor<option>Master<option>Doctorate / PhD</select><select name=field id=fld></select>
 <script id=unis type="application/json"><?=json_encode(array_map(fn($x)=>['id'=>$x['id'],'country'=>$x['country'],'name'=>$x['name'],'fields'=>$x['fields']],$unis),JSON_HEX_TAG)?></script>
 <?php else:?><select name=job><?php foreach($jobs as $j)echo '<option value='.$j['id'].'>'.h($j['code'].' · '.$j['title'].' · '.$j['company'].' · '.$j['salary']).'</option>';?></select><?php endif?>
 <textarea readonly rows=5><?=h(@file_get_contents(__DIR__.'/contrat.txt'))?></textarea><label><input type=checkbox name=ok value=1> J’ai lu et j’accepte le contrat de prestation</label><br><button>Créer le dossier</button></form></details>
 <?php if(!$adm):?><h2>Dossiers</h2><button type=button class=addbtn>Ajouter les dossiers</button><?php foreach($apps as $a)card($a);if(!$apps)echo '<p>Aucun dossier.</p>';endif;}endif?>
</main><script>
const U=JSON.parse(document.getElementById('unis')?.textContent||'[]'),$=s=>document.querySelector(s),dest=$('#dest'),uni=$('#uni'),fld=$('#fld');
function ff(){const x=U.find(y=>y.id==uni.value);fld.innerHTML=(x?x.fields.split(','):[]).map(f=>`<option>${f.trim()}</option>`).join('')}
function fu(){uni.innerHTML=U.filter(x=>x.country==dest.value).map(x=>`<option value="${x.id}">${x.name}</option>`).join('');ff()}
if(dest){dest.onchange=fu;uni.onchange=ff;fu()}

const FT={pdf:'PDF',doc:'Word',docx:'Word',xls:'Excel',xlsx:'Excel',jpg:'Image',jpeg:'Image',png:'Image'};
const IC={clip:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>',
file:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>',
img:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>'};
const esc=x=>x.replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
document.querySelectorAll('input[type=file]').forEach(function(inp){
 inp.classList.add('filehide');
 const b=document.createElement('label');b.className='filebtn';b.innerHTML=IC.clip+'<span>Choisir un fichier</span>';
 inp.parentNode.insertBefore(b,inp);
 b.addEventListener('click',function(){inp.click();});
 inp.addEventListener('change',function(){const f=inp.files[0];if(!f)return;const e=(f.name.split('.').pop()||'').toLowerCase();const t=FT[e]||e.toUpperCase();const ic=(t==='Image')?IC.img:IC.file;b.innerHTML=ic+'<span>'+esc(t+' \u2014 '+f.name)+'</span>';b.classList.add('has');});
});

document.querySelectorAll('.voirbtn').forEach(function(b){b.addEventListener('click',function(){const r=document.getElementById(b.dataset.c);if(!r)return;const v=r.style.display==='none';r.style.display=v?'':'none';b.textContent=v?'Masquer \u25B4':'Voir \u25BE';});});
document.querySelectorAll('.addbtn').forEach(function(b){b.addEventListener('click',function(){const on=document.body.classList.toggle('showadd');document.querySelectorAll('.addbtn').forEach(function(x){x.textContent=on?'Masquer les ajouts':'Ajouter les dossiers';});});});
function inPer(t,p){if(!t)return false;const d=new Date(t.replace(' ','T'));const n=new Date();const day=(n.getDay()+6)%7;const mon=new Date(n);mon.setDate(n.getDate()-day);mon.setHours(0,0,0,0);
if(p=='week')return d>=mon&&d<=n;
if(p=='pweek'){const pm=new Date(mon);pm.setDate(mon.getDate()-7);return d>=pm&&d<mon;}
if(p=='month'){const fm=new Date(n.getFullYear(),n.getMonth(),1);return d>=fm&&d<=n;}
if(p=='year'){const fy=new Date(n.getFullYear(),0,1);return d>=fy&&d<=n;}
return false;}
document.querySelectorAll('.agper').forEach(function(b){b.addEventListener('click',function(){const w=b.closest('.agwrap');w.querySelectorAll('.agper').forEach(function(x){x.classList.remove('on');});b.classList.add('on');let v=0;w.querySelectorAll('tr.agact').forEach(function(r){const sh=inPer(r.dataset.t,b.dataset.p);r.style.display=sh?'':'none';if(sh)v++;});const c=w.querySelector('.agcount');if(c)c.textContent=v+' action(s) sur la période';});});
document.querySelectorAll('.agcandbtn').forEach(function(b){b.addEventListener('click',function(){const d=b.closest('.agwrap').querySelector('.agcand');const v=d.style.display==='none';d.style.display=v?'':'none';b.textContent=v?'Masquer les candidats ▴':'Voir les candidats ajoutés ▾';});});
document.querySelectorAll('.agwrap').forEach(function(w){const b=w.querySelector('.agper[data-p="week"]');if(b)b.click();});
const hb=document.getElementById('hambbtn'),hm=document.getElementById('hmenu');
if(hb)hb.addEventListener('click',function(e){e.stopPropagation();hm.classList.toggle('open');});
document.addEventListener('click',function(e){if(hm&&hm.classList.contains('open')&&!hm.contains(e.target)&&e.target!==hb)hm.classList.remove('open');});
</script></body></html>
