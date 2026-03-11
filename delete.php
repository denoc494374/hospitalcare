<?php

require 'config.php';

if (isset($_GET['delete_patient'])) {
  $patient_id = $_GET['delete_patient'];
  // First delete related consultations
  $stmt = $pdo->prepare("DELETE FROM consultations WHERE patient_id = ?");
  $stmt->execute([$patient_id]);
  // Then delete the patient
  $stmt = $pdo->prepare("DELETE FROM patients WHERE patient_id = ?");
  $stmt->execute([$patient_id]);
  header("Location: landing.php");
  exit;
}

if (isset($_GET['delete_consultation'])) {
  $consultation_id = $_GET['delete_consultation'];
  $stmt = $pdo->prepare("DELETE FROM consultations WHERE consultation_id = ?");
  $stmt->execute([$consultation_id]);
  header("Location: landing.php");
  exit;
}

?>