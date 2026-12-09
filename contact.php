<?php
require 'config.php'; $pageTitle='Contact Us'; $success=''; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['customer_name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??''); $event=trim($_POST['event_type']??''); $date=$_POST['event_date']??''; $message=trim($_POST['message']??'');
  if($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)){ $error='Please enter your name and a valid email address.'; }
  elseif($date!=='' && $date < date('Y-m-d')){ $error='Please choose a future event date.'; }
  else { $stmt=$pdo->prepare("INSERT INTO contact_enquiry(customer_name,email,phone,event_type,event_date,message) VALUES(?,?,?,?,NULLIF(?,''),?)"); $stmt->execute([$name,$email,$phone,$event,$date,$message]); $success='Thank you! Your enquiry has been submitted. Our team will contact you soon.'; }
}
require 'includes/header.php';
?>
<section class="page-hero"><span class="eyebrow">Let's make it happen</span><h1>Contact Us</h1><p>Share a few details about your event and we will get back to you.</p></section>
<section class="section"><div class="split"><div><h2 style="font-size:34px">Tell us about your celebration</h2><p class="muted">Whether you have a complete plan or just an idea, we would love to hear from you.</p><p><b>Email</b><br><?= e(setting('contact_email','hello@grandvista.example')) ?></p><p><b>Phone</b><br><?= e(setting('contact_phone','+91 98765 43210')) ?></p><p class="muted">Your submitted details are saved securely in the website database for the admin team to review.</p></div><div class="form-wrap">
<?php if($success): ?><div class="notice"><?= e($success) ?></div><?php endif; ?><?php if($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><div class="form-grid">
<div class="field"><label for="customer_name">Full name *</label><input id="customer_name" name="customer_name" required maxlength="100" value="<?= e($_POST['customer_name']??'') ?>"></div>
<div class="field"><label for="email">Email address *</label><input id="email" name="email" type="email" required maxlength="100" value="<?= e($_POST['email']??'') ?>"></div>
<div class="field"><label for="phone">Phone number</label><input id="phone" name="phone" maxlength="15" value="<?= e($_POST['phone']??'') ?>"></div>
<div class="field"><label for="event_type">Event type</label><select id="event_type" name="event_type"><option value="">Select an event</option><?php foreach(['Wedding','Birthday Party','Corporate Event','Engagement','Anniversary','Other'] as $opt): ?><option <?= (($_POST['event_type']??($_GET['event']??''))===$opt)?'selected':'' ?> value="<?= e($opt) ?>"><?= e($opt) ?></option><?php endforeach; ?></select></div>
<div class="field full"><label for="event_date">Preferred event date</label><input id="event_date" name="event_date" type="date" min="<?= date('Y-m-d') ?>" value="<?= e($_POST['event_date']??'') ?>"></div>
<div class="field full"><label for="message">Tell us about your event</label><textarea id="message" name="message" maxlength="5000" placeholder="Guest count, location, theme or any other details..."><?= e($_POST['message']??'') ?></textarea></div>
<div class="field full"><button class="btn" type="submit">Submit Enquiry</button></div></div></form></div></div></section>
<?php require 'includes/footer.php'; ?>
