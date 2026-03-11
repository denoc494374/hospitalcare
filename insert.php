<?php

require 'config.php';

if (isset($_POST['add_patient'])) {
  $full_name = $_POST['full_name'];
  $age = $_POST['age'];
  $contact_number = !empty($_POST['phone_number']) ? $_POST['phone_number'] : null;
  $stmt = $pdo->prepare("INSERT INTO patients (full_name, age, contact_number) VALUES (?, ?, ?)");
  $stmt->execute([$full_name, $age, $contact_number]);
  header("Location: landing.php");
  exit;
}

if (isset($_POST['add_consultation'])) {
  $patient_id = $_POST['patient_id'];
  $consultation_date = $_POST['consultation_date'];
  $diagnosis = $_POST['diagnosis'];
  $doctor_name = $_POST['doctor_name'] ?? 'Dr. Default'; 
  $treatment = $_POST['treatment'] ?? ''; 
  $stmt = $pdo->prepare("INSERT INTO consultations (patient_id, doctor_name, consultation_date, diagnosis, treatment) VALUES (?, ?, ?, ?, ?)");
  $stmt->execute([$patient_id, $doctor_name, $consultation_date, $diagnosis, $treatment]);
  header("Location: landing.php");
  exit;
}

?>