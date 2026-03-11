<?php

require 'config.php';

$stmt = $pdo->query("SELECT * FROM patients");
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $pdo->query("
  SELECT c.consultation_id, c.patient_id, c.doctor_name, c.consultation_date, c.diagnosis, c.treatment,
         p.full_name AS patient_name
  FROM consultations c
  JOIN patients p ON c.patient_id = p.patient_id
");
$consultations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>