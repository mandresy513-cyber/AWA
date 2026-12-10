<?php
// LOCAL (XAMPP) : root sans mot de passe — la base aua_awa est créée automatiquement.
// EN LIGNE (InfinityFree — ex : aua-agency.kesug.com) : les identifiants viennent du
// panneau VistaPanel (MySQL Databases). Le nom de la base DOIT commencer par votre
// identifiant de compte (if0_XXXXX). Si aua-agency.kesug.com est un NOUVEAU compte
// InfinityFree (pas celui de JOB MDG), remplacez host/user/pass/db ci-dessous par les
// valeurs affichées dans SON panneau.
$local=empty($_SERVER['HTTP_HOST'])||in_array($_SERVER['HTTP_HOST'],['localhost','127.0.0.1']);
return $local?
 ['host'=>'localhost','db'=>'aua_awa','user'=>'root','pass'=>'']:
 ['host'=>'sql107.infinityfree.com','db'=>'if0_42888945_aua_awa','user'=>'if0_42888945','pass'=>'9tYvRFm2gaRIeP'];
