<?php

require 'config.php';

// UPDATE PATIENT
if (isset($_POST['update_patient'])) {
  $patient_id = $_POST['patient_id'];
  $full_name = $_POST['full_name'];
  $age = $_POST['age'];
  $contact_number = !empty($_POST['phone_number']) ? $_POST['phone_number'] : null;

  $stmt = $pdo->prepare("UPDATE patients SET full_name = ?, age = ?, contact_number = ? WHERE patient_id = ?");
  $stmt->execute([$full_name, $age, $contact_number, $patient_id]);
  header("Location: landing.php");
  exit;
}

// UPDATE CONSULTATION
if (isset($_POST['update_consultation'])) {
  $consultation_id = $_POST['consultation_id'];
  $patient_id = $_POST['patient_id'];
  $consultation_date = $_POST['consultation_date'];
  $diagnosis = $_POST['diagnosis'];
  $doctor_name = $_POST['doctor_name'] ?? 'Dr. Default';
  $treatment = $_POST['treatment'] ?? '';

  $stmt = $pdo->prepare("UPDATE consultations SET patient_id = ?, doctor_name = ?, consultation_date = ?, diagnosis = ?, treatment = ? WHERE consultation_id = ?");
  $stmt->execute([$patient_id, $doctor_name, $consultation_date, $diagnosis, $treatment, $consultation_id]);
  header("Location: landing.php");
  exit;
}

?>

