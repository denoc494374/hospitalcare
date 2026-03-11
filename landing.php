<?php

require 'config.php';
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';

?>

<style>


body {
    font-family: Arial, sans-serif;
    background-color: #cc2121;
    margin: 0;
    padding: 20px;
    color: #000000;
}

h2 {
    color: #0080ff;
    text-align: center;
    margin-bottom: 30px;
    font-size: 2.5em;
}

h3 {
    color: #34495e;
    margin-top: 40px;
    margin-bottom: 20px;
    font-size: 1.8em;
    border-bottom: 2px solid #3498db;
    padding-bottom: 10px;
}

form {
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #555;
}

input[type="text"],
input[type="datetime-local"],
select,
textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 14px;
}

textarea {
    height: 80px;
    resize: vertical;
}

button {
    background-color: #3498db;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    margin-right: 10px;
}

button:hover {
    background-color: #2980b9;
}

a {
    color: #e74c3c;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

hr {
    border: none;
    height: 1px;
    background-color: #ddd;
    margin: 40px 0;
}

table {
    width: 100%;
    border-collapse: collapse;
    background-color: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 30px;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #3498db;
    color: white;
    font-weight: bold;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f1f1f1;
}

td a {
    margin-right: 10px;
}
</style>

<h2>HealthyCare Hospital</h2>

<?php

$editPatient = null;
if (isset($_GET['edit_patient'])) {
  $stmt = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
  $stmt->execute([$_GET['edit_patient']]);
  $editPatient = $stmt->fetch(PDO::FETCH_ASSOC);
}

$editConsultation = null;
if (isset($_GET['edit_consultation'])) {
  $stmt = $pdo->prepare("SELECT * FROM consultations WHERE consultation_id = ?");
  $stmt->execute([$_GET['edit_consultation']]);
  $editConsultation = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>





<!-- consultaion section -->
<h3><?= $editConsultation ? 'Update consultation' : 'Add consultation' ?></h3>



<form method="POST">
  <?php if (!empty($editConsultation)): ?>
    <input type="hidden" name="consultation_id" value="<?= $editConsultation['consultation_id'] ?>">
  <?php endif; ?>



  <label>Patient:</label>
  <select name="patient_id" required>
    <option value="">-- Select Patient --</option>
    <?php foreach ($patients as $patient): ?>
      <option value="<?= $patient['patient_id'] ?>"
        <?= (!empty($editConsultation) && $editConsultation['patient_id'] == $patient['patient_id']) ? 'selected' : '' ?>>
        <?= $patient['full_name'] . ' (Age: ' . $patient['age'] . ')' ?>
      </option>
    <?php endforeach; ?>
  </select><br>

  <label>Doctor Name:</label>
  <input type="text" name="doctor_name" value="<?= !empty($editConsultation) ? $editConsultation['doctor_name'] : '' ?>" required><br>

  <label>Consultation Date:</label>
  <input type="datetime-local" name="consultation_date" value="<?= !empty( $editConsultation) ? date('Y-m-d\TH:i', strtotime( $editConsultation['consultation_date'])) : '' ?>" required><br>

  <label>Diagnosis:</label>
  <textarea name="diagnosis" required><?= !empty($editConsultation) ? $editConsultation['diagnosis'] : '' ?></textarea><br>

  <label>Treatment:</label>
  <textarea name="treatment"><?= !empty($editConsultation) ? $editConsultation['treatment'] : '' ?></textarea><br>



  <?php if (!empty( $editConsultation)): ?>
    <button type="submit" name="update_consultation">Update</button>
    <a href="landing.php">Cancel</a>
  <?php else: ?>
    <button type="submit" name="add_consultation">Add</button>
  <?php endif; ?>
</form>



<hr>



<h3>Consultation List</h3>
<table border="1" cellpadding="10">
  <tr>
    <th>Consultation ID</th>
    <th>Patient Name</th>
    <th>Doctor Name</th>
    <th>Consultation Date</th>
    <th>Diagnosis</th>
    <th>Treatment</th>
    <th>Actions</th>
  </tr>

  <?php foreach ($consultations as $consultation): ?>
  <tr>
    <td><?= $consultation['consultation_id'] ?></td>
    <td><?= $consultation['patient_name'] ?></td>
    <td><?= $consultation['doctor_name'] ?></td>
    <td><?= $consultation['consultation_date'] ?></td>
    <td><?= $consultation['diagnosis'] ?></td>
    <td><?= $consultation['treatment'] ?></td>
    <td>
      <a href="?edit_consultation=<?= $consultation['consultation_id'] ?>">Edit</a> |
      <a href="?delete_consultation=<?= $consultation['consultation_id'] ?>">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>



<!-- customer section -->

<h3><?= $editPatient ? 'Update Patient' : 'Add Patient' ?></h3>



<form method="POST">
  <?php if (!empty($editPatient)): ?>
    <input type="hidden" name="patient_id" value="<?= $editPatient['patient_id'] ?>">
  <?php endif; ?>



  <label>Full Name:</label>
  <input type="text" name="full_name" value="<?= !empty($editPatient) ? $editPatient['full_name'] : '' ?>" required><br>



  <label>Age:</label>
  <input type="text" name="age" value="<?= !empty($editPatient) ? $editPatient['age'] : '' ?>" required><br>



  <label>Phone Number:</label>
  <input type="text" name="phone_number" value="<?= !empty($editPatient) ? $editPatient['contact_number'] : '' ?>"><br>



  <?php if (!empty($editPatient)): ?>
    <button type="submit" name="update_patient">Update</button>
    <a href="landing.php">Cancel</a>
  <?php else: ?>
    <button type="submit" name="add_patient">Add Patient</button>
  <?php endif; ?>
</form>



<hr>



<h3>Patient List</h3>

<table border="1" cellpadding="10">

  <tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Age</th>
    <th>Phone Number</th>
    <th>Actions</th>
  </tr>
  <?php foreach ($patients as $patient): ?>

  <tr>

    <td><?= $patient['patient_id'] ?></td>
    <td><?= $patient['full_name'] ?></td>
    <td><?= $patient['age'] ?></td>
    <td><?= $patient['contact_number'] ?></td>

    <td>
      <a href="?edit_patient=<?= $patient['patient_id'] ?>">Edit</a> |
      <a href="?delete_patient=<?= $patient['patient_id'] ?>">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>



