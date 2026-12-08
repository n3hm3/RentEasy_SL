<?php
require __DIR__.'/../app/bootstrap.php';
if(PHP_SAPI!=='cli'){http_response_code(403);exit("Run this script from Command Prompt, not the browser.\n");}
$accounts=[
 ['RentEasy Administrator','admin@renteasy.test','Admin12345!','admin'],
 ['Demo Landlord','landlord@renteasy.test','Landlord12345!','landlord'],
 ['Demo Tenant','tenant@renteasy.test','Tenant12345!','tenant'],
 ['Demo Property Agent','agent@renteasy.test','Agent12345!','agent'],
];
foreach($accounts as [$name,$email,$password,$role]){$s=db()->prepare('SELECT id FROM users WHERE email=?');$s->execute([$email]);if($s->fetch()){echo "Exists: $email\n";continue;}$s=db()->prepare('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)');$s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);echo "Created: $email ($role)\n";}
$landlord=db()->query("SELECT id FROM users WHERE email='landlord@renteasy.test'")->fetchColumn();$agent=db()->query("SELECT id FROM users WHERE email='agent@renteasy.test'")->fetchColumn();$count=(int)db()->query('SELECT COUNT(*) FROM properties')->fetchColumn();if(!$count){$s=db()->prepare("INSERT INTO properties(owner_id,agent_id,title,description,property_type,city,district,area,bedrooms,bathrooms,rent_amount,rent_period,status) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)");$s->execute([$landlord,$agent,'Demo two-bedroom house','A demonstration rental listing. Replace this sample with verified property information before public use.','house','Freetown','Western Area Urban','Wilberforce',2,2,3500,'month','published']);echo "Created one sample published listing.\n";}
echo "\nDemo seeding complete. Change demo passwords before public deployment.\n";
