<?php session_start(); ?>

<div class="container">
<div class="card">
<div class="container employment-page">
<div class="card employment-card">
    
<form method="POST" action="appraisal_step2.php">

<h2>Section 1: Employment Details</h2>

<label>Appraisal Period</label>
<input name="appraisal_period" required>

<label>Personal Number</label>
<input name="personal_number" required>

<label>Surname</label>
<input name="surname" required>

<label>First Name</label>
<input name="firstname" required>

<label>Other Names</label>
<input name="othernames">

<label>Designation</label>
<input name="designation">

<label>Terms of Service</label>
<select name="terms_of_service" required>
    <option value="Permanent">Permanent</option>
    <option value="Contract">Contract</option>
</select>

<label>Job Group / Pay Grade</label>
<input name="job_group">

<label>Ministry / State Department</label>
<input name="ministry">

<label>Directorate / Division</label>
<input name="directorate">

<label>Section / Unit</label>
<input name="section_unit">

<label>Duty Station</label>
<input name="duty_station">

<label>Supervisor Name</label>
<input name="supervisor_name">

<label>Supervisor Designation</label>
<input name="supervisor_designation">

<button type="submit">Next → Performance Section</button>

</form>

</div>
</div>