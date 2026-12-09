<?php
require __DIR__.'/../auth_contract.php';
function check($condition, $message) { if (!$condition) throw new RuntimeException($message); }
$db=internshipDatabase();
$db->query('CREATE TEMPORARY TABLE compte (Nom_d_utilisateur VARCHAR(254), mot_de_pass VARCHAR(255), role VARCHAR(40))');
$stmt=$db->prepare('INSERT INTO compte VALUES (?, ?, ?)');
foreach ([['intern','stagiaire'],['admin','administrateur'],['secretary','secraitaire']] as [$name,$role]) {
    $hash=password_hash('synthetic-password',PASSWORD_DEFAULT);
    $stmt->bind_param('sss',$name,$hash,$role);
    $stmt->execute();
}
$stmt->close();
$db->query("INSERT INTO compte VALUES ('legacy','plaintext-fixture','stagiaire')");
check(verifyInternshipAccount($db,'intern','synthetic-password',['stagiaire'])==='stagiaire','Intern login');
check(verifyInternshipAccount($db,'admin','synthetic-password',['administrateur'])==='administrateur','Admin login');
check(verifyInternshipAccount($db,'admin','synthetic-password',['stagiaire'])===null,'Admin cannot enter intern portal');
check(verifyInternshipAccount($db,'intern','synthetic-password',['administrateur'])===null,'Intern cannot enter admin portal');
check(verifyInternshipAccount($db,'secretary','synthetic-password',['administrateur'])===null,'Legacy secretary role not authorized');
check(verifyInternshipAccount($db,'intern','wrong',['stagiaire'])===null,'Wrong password');
check(verifyInternshipAccount($db,"' OR 1=1 -- ",'synthetic-password',['stagiaire'])===null,'Injection rejected');
check(verifyInternshipAccount($db,'legacy','plaintext-fixture',['stagiaire'])===null,'Plaintext fallback disabled');
echo "8 internship authentication checks passed\n";
